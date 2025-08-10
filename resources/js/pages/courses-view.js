// Course View Page Interactions (UI only)
// Functions extracted from view.blade.php

(function() {
    const root = document.getElementById('courseViewRoot');
    if(!root) return; // Not on this page
    const courseId = root.getAttribute('data-course-id');

    let currentSection = '';
    let editingMaterialId = null;

    function getCsrf() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    // Toast Notification System
    function showToast(message, type = 'info', duration = 4000) {
        const toastContainer = document.getElementById('toastContainer');
        if(!toastContainer) return;
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        const icons = { success: 'fa-check-circle', error: 'fa-exclamation-triangle', warning: 'fa-exclamation-circle', info: 'fa-info-circle' };
        toast.innerHTML = `
            <i class="fas ${icons[type]} toast-icon"></i>
            <span>${message}</span>
            <i class="fas fa-times toast-close" data-close></i>
        `;
        toastContainer.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 50);
        setTimeout(() => { toast.classList.remove('show'); setTimeout(() => toast.remove(), 350); }, duration);
        toast.querySelector('[data-close]')?.addEventListener('click', () => toast.remove());
    }

    // Section Management
    window.addNewSection = function addNewSection() {
        document.getElementById('sectionModal').style.display = 'flex';
        document.getElementById('sectionName').focus();
    };

    window.closeSectionModal = function closeSectionModal() {
        document.getElementById('sectionModal').style.display = 'none';
        document.getElementById('sectionForm').reset();
    };

    window.toggleSection = function toggleSection(sectionName) {
        const section = document.querySelector(`[data-section="${sectionName}"] .section-content`);
        const toggle = document.querySelector(`[data-section="${sectionName}"] .section-toggle`);
        if(!section || !toggle) return;
        if (section.style.maxHeight === '0px' || section.style.maxHeight === '') {
            section.style.maxHeight = section.scrollHeight + 'px';
            toggle.style.transform = 'rotate(180deg)';
        } else {
            section.style.maxHeight = '0px';
            toggle.style.transform = 'rotate(0deg)';
        }
    };

    // Material Management
    window.addNewMaterial = function addNewMaterial() {
        currentSection = '';
        const modal = document.getElementById('materialModal');
        const form = document.getElementById('materialForm');
        const typeSelect = document.getElementById('materialType');
        const title = document.getElementById('materialTitle');
        if(!modal || !form) return;
        modal.style.display = 'flex';
        form.reset();
        if(typeSelect) typeSelect.value = 'file';
        toggleMaterialFields();
        title && title.focus();
    };

    window.addContentToSection = function addContentToSection(sectionName) {
        currentSection = sectionName;
        const modal = document.getElementById('materialModal');
        const form = document.getElementById('materialForm');
        const typeSelect = document.getElementById('materialType');
        const sectionSelect = document.getElementById('materialSection');
        if(!modal || !form) return;
        modal.style.display = 'flex';
        form.reset();
        if(typeSelect) typeSelect.value = 'file';
        if(sectionSelect) sectionSelect.value = sectionName;
        toggleMaterialFields();
        document.getElementById('materialTitle')?.focus();
    };

    window.closeMaterialModal = function closeMaterialModal() {
        document.getElementById('materialModal').style.display = 'none';
        document.getElementById('materialForm').reset();
    };

    window.scrollToSection = function scrollToSection(elementId) {
        document.getElementById(elementId)?.scrollIntoView({ behavior: 'smooth' });
    };

    // Fetch and edit material
    window.editMaterial = function editMaterial(materialId) {
        editingMaterialId = materialId;
        fetch(`/courses/${courseId}/materials/${materialId}`)
            .then(r => r.json())
            .then(data => {
                if(!data.success) { showToast(data.message || 'Failed to load material', 'error'); return; }
                const m = data.material;
                document.getElementById('editMaterialId').value = m.id;
                document.getElementById('editMaterialTitle').value = m.title;
                document.getElementById('editMaterialSection').value = m.section || '';
                document.getElementById('editMaterialDescription').value = m.description || '';
                (m.is_private ? document.getElementById('editPrivate') : document.getElementById('editPublic')).checked = true;
                createEditContentFields(m);
                document.getElementById('editMaterialModal').style.display = 'flex';
            }).catch(err => { console.error(err); showToast('Error loading material', 'error'); });
    };

    function createEditContentFields(material) {
        const container = document.getElementById('editContentContainer');
        if(!container) return;
        if (material.type === 'text') {
            container.innerHTML = `<div><label class="block text-sm font-medium text-gray-700 mb-2">Content</label><textarea id="editMaterialContent" rows="6" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">${material.content || ''}</textarea></div>`;
        } else if (material.type === 'file') {
            container.innerHTML = `<div><label class="block text-sm font-medium text-gray-700 mb-2">Current File</label><div class="flex items-center space-x-3 mb-3 p-3 bg-gray-50 rounded-lg"><i class="fas fa-file text-indigo-600"></i><span>${material.file_name || material.original_name}</span>${material.file_size ? `<span class=\"text-gray-500 text-sm\">(${(material.file_size / 1024).toFixed(1)} KB)</span>` : ''}</div><label class="block text-sm font-medium text-gray-700 mb-2">Replace File (Optional)</label><input type="file" id="editMaterialFile" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></div>`;
        } else if (material.type === 'link') {
            container.innerHTML = `<div><label class="block text-sm font-medium text-gray-700 mb-2">URL</label><input type="url" id="editMaterialUrl" value="${material.url || ''}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></div>`;
        }
    }

    window.closeEditMaterialModal = function closeEditMaterialModal() {
        document.getElementById('editMaterialModal').style.display = 'none';
        document.getElementById('editMaterialForm').reset();
        document.getElementById('editContentContainer').innerHTML = '';
        editingMaterialId = null;
    };

    window.toggleMaterialPrivacy = function toggleMaterialPrivacy(materialId, currentPrivacy) {
        const newPrivacy = !currentPrivacy;
        fetch(`/courses/${courseId}/materials/${materialId}/privacy`, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': getCsrf(), 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify({ is_private: newPrivacy })
        }).then(r => r.json()).then(data => {
            if(data.success) { showToast(`Material ${newPrivacy ? 'made private' : 'made public'} successfully!`, 'success'); setTimeout(()=>window.location.reload(), 800); }
            else showToast(data.message || 'Failed to update privacy', 'error');
        }).catch(e => { console.error(e); showToast('Error updating privacy', 'error'); });
    };

    window.deleteMaterial = function deleteMaterial(materialId) {
        const confirmModal = document.createElement('div');
        confirmModal.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4';
        confirmModal.id = `deleteModal-${materialId}`;
        confirmModal.innerHTML = `\n            <div class="bg-white rounded-xl max-w-md w-full p-6">\n                <div class=\"flex items-center mb-4\">\n                    <div class=\"w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4\">\n                        <i class=\"fas fa-trash text-red-600 text-xl\"></i>\n                    </div>\n                    <div>\n                        <h3 class=\"text-lg font-semibold text-gray-800\">Delete Material</h3>\n                        <p class=\"text-gray-600 text-sm\">This action cannot be undone</p>\n                    </div>\n                </div>\n                <p class=\"text-gray-700 mb-6\">Are you sure you want to delete this material? This will permanently remove it from the course.</p>\n                <div class=\"flex justify-end space-x-3\">\n                    <button data-cancel class=\"px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50\">Cancel</button>\n                    <button data-confirm class=\"px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700\">Delete Material</button>\n                </div>\n            </div>`;
        document.body.appendChild(confirmModal);
        confirmModal.querySelector('[data-cancel]').addEventListener('click', ()=>confirmModal.remove());
        confirmModal.querySelector('[data-confirm]').addEventListener('click', ()=>{ confirmModal.remove(); confirmDeleteMaterial(materialId); });
    };

    function confirmDeleteMaterial(materialId) {
        showToast('Deleting material...', 'info', 1800);
        fetch(`/courses/${courseId}/materials/${materialId}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': getCsrf(), 'Accept': 'application/json' } })
            .then(r => { if(!r.ok) throw new Error('Delete failed'); return r.json(); })
            .then(data => {
                if(data.success){ showToast('Material deleted successfully!', 'success'); const el = document.getElementById(`material-${materialId}`); if(el){ const sectionEl = el.closest('.section-card'); el.remove(); if(sectionEl && sectionEl.querySelectorAll('[id^="material-"]').length===0){ sectionEl.remove(); const sectionsWrapper = document.getElementById('courseSections'); if(sectionsWrapper && sectionsWrapper.querySelectorAll('.section-card').length===0){ sectionsWrapper.innerHTML = `<div class=\"bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center\"><div class=\"w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4\"><i class=\"fas fa-book text-gray-400 text-2xl\"></i></div><h3 class=\"text-lg font-medium text-gray-800 mb-2\">No Course Content Yet</h3><p class=\"text-gray-500 mb-4\">Start building your course by adding sections and materials.</p><button onclick=\"addNewSection()\" class=\"px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700\"><i class=\"fas fa-plus mr-2\"></i>Add First Section</button></div>`; } } } } else showToast(data.message || 'Failed to delete material', 'error'); })
            .catch(e => { console.error(e); showToast('Error deleting material', 'error'); });
    }

    // Section form submission
    document.getElementById('sectionForm')?.addEventListener('submit', e => {
        e.preventDefault();
        const sectionName = document.getElementById('sectionName').value;
        if(!sectionName.trim()) return;
        fetch(`/courses/${courseId}/sections`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': getCsrf() }, body: JSON.stringify({ section_name: sectionName }) })
            .then(r => r.json())
            .then(data => {
                if(data.success){
                    const container = document.getElementById('courseSections');
                    const noMsg = container.querySelector('.text-center .text-lg');
                    if(noMsg) noMsg.closest('.text-center').remove();
                    const newSection = createSectionElement(sectionName);
                    container.appendChild(newSection);
                    const option = new Option(sectionName, sectionName);
                    document.getElementById('materialSection').appendChild(option);
                    closeSectionModal();
                    showToast(data.message || 'Section created', 'success');
                } else showToast(data.error || 'Failed to create section', 'error');
            }).catch(err => { console.error(err); showToast('Failed to create section', 'error'); });
    });

    // Edit material form submission
    document.getElementById('editMaterialForm')?.addEventListener('submit', e => {
        e.preventDefault();
        const materialId = document.getElementById('editMaterialId').value;
        const title = document.getElementById('editMaterialTitle').value;
        const section = document.getElementById('editMaterialSection').value || 'General';
        const description = document.getElementById('editMaterialDescription').value;
        if(!title.trim()) { showToast('Please enter a title for the material', 'warning'); return; }
        const formData = new FormData();
        formData.append('title', title);
        formData.append('section_name', section);
        formData.append('description', description);
        formData.append('_token', getCsrf());
        formData.append('_method', 'PUT');
        const contentField = document.getElementById('editMaterialContent');
        const fileField = document.getElementById('editMaterialFile');
        const urlField = document.getElementById('editMaterialUrl');
        if (contentField) formData.append('content', contentField.value);
        else if (fileField && fileField.files[0]) formData.append('file', fileField.files[0]);
        else if (urlField) { const url = urlField.value; if(!url.trim()) { showToast('Please enter a URL', 'warning'); return; } formData.append('content', url); }
        showToast('Updating material...', 'info', 1200);
        fetch(`/courses/${courseId}/materials/${materialId}`, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
            .then(r => { if(!r.ok){ if(r.status===422) return r.json().then(d=>{ const errors = Object.values(d.details||{}).flat(); showToast(errors.join(', ')||'Validation error','error'); throw new Error('Validation');}); throw new Error('Request failed'); } return r.json(); })
            .then(data => { if(data.success){ showToast('Material updated successfully!','success'); closeEditMaterialModal(); setTimeout(()=>window.location.reload(), 800);} else showToast(data.message||'Failed to update material','error'); })
            .catch(err => { if(err.message==='Validation') return; console.error(err); showToast('Error updating material','error'); });
    });

    function createSectionElement(sectionName){
        const div = document.createElement('div');
        div.className = 'section-card bg-white rounded-xl shadow-sm border border-gray-200 p-6';
        div.setAttribute('data-section', sectionName);
        div.innerHTML = `\n            <div class="flex justify-between items-center mb-4">\n                <h3 class="text-xl font-semibold text-gray-800">${sectionName}</h3>\n                <div class="flex items-center space-x-2">\n                    <button onclick=\"editSection('${sectionName}')\" class="text-gray-400 hover:text-gray-600"><i class="fas fa-edit"></i></button>\n                    <button onclick=\"toggleSection('${sectionName}')\" class="text-gray-400 hover:text-gray-600"><i class="fas fa-chevron-down section-toggle"></i></button>\n                </div>\n            </div>\n            <div class="expandable-section section-content" style="max-height: none;">\n                <div class="space-y-4">\n                    <button onclick=\"addContentToSection('${sectionName}')\" class="w-full p-4 border-2 border-dashed border-gray-300 rounded-lg text-gray-500 hover:border-indigo-500 hover:text-indigo-500 transition-colors add-section-btn"><i class="fas fa-plus mr-2"></i>Add Content to This Section</button>\n                </div>\n            </div>`;
        return div;
    }

    window.toggleMaterialFields = function toggleMaterialFields() {
        const materialType = document.getElementById('materialType')?.value;
        const textField = document.getElementById('textField');
        const fileField = document.getElementById('fileField');
        if(!textField || !fileField) return;
        if (materialType === 'text') { textField.style.display = 'block'; fileField.style.display = 'none'; }
        else { textField.style.display = 'none'; fileField.style.display = 'block'; }
    };

})();
