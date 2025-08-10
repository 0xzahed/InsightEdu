// Gradebook Instructor Page Script (extracted from Blade)
// Handles autosave, filtering, view toggling, and placeholder actions.

(() => {
	const root = document.getElementById('gradebookRoot');
	const updateUrl = root?.getAttribute('data-update-url');
	const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

	function autoSaveGrade(input) {
		if (!updateUrl) return;
		const studentId = input.getAttribute('data-student-id');
		const assignmentType = input.getAttribute('data-assignment-type');
		const grade = input.value;
		const courseSelect = document.getElementById('courseSelect');
		const courseId = courseSelect ? courseSelect.value : null;

		// Enforce max constraint: if exceeded, clear and abort (interaction only)
		const maxAttr = input.getAttribute('max');
		if (maxAttr && grade !== '') {
			const max = parseFloat(maxAttr);
			if (!isNaN(max) && parseFloat(grade) > max) {
				input.value = '';
				setCellState(input, 'error');
				return;
			}
		}

		// Loading style
		setCellState(input, 'loading');

		fetch(updateUrl, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-CSRF-TOKEN': csrfToken,
				'Accept': 'application/json'
			},
			body: JSON.stringify({
				student_id: studentId,
				assignment_type: assignmentType,
				grade: grade,
				course_id: courseId
			})
		})
			.then(r => r.json())
			.then(data => {
				if (data.success) {
					setCellState(input, 'success');
				} else {
					setCellState(input, 'error');
					console.error('Failed to save grade:', data.message);
				}
			})
			.catch(err => {
				setCellState(input, 'error');
				console.error('Network error:', err);
			});
	}

	function setCellState(input, state) {
		const map = {
			loading: { border: '#f59e0b', bg: '#fef3c7', timeout: 0 },
			success: { border: '#10b981', bg: '#dcfce7', timeout: 2000 },
			error: { border: '#ef4444', bg: '#fecaca', timeout: 3000 }
		};
		const cfg = map[state];
		if (!cfg) return;
		input.style.borderColor = cfg.border;
		input.style.backgroundColor = cfg.bg;
		if (cfg.timeout) {
			setTimeout(() => {
				input.style.borderColor = '';
				input.style.backgroundColor = '';
			}, cfg.timeout);
		}
	}

	function changeCourse() {
		const select = document.getElementById('courseSelect');
		if (!select) return;
		const courseId = select.value;
		const endpoint = root?.getAttribute('data-course-endpoint');
		if (!endpoint) {
			// fallback full reload
			const url = new URL(window.location.href);
			url.searchParams.set('course_id', courseId);
			window.location.href = url.toString();
			return;
		}
		// Lightweight loading state
		select.disabled = true;
		fetch(`${endpoint}?course_id=${courseId}`, { headers: { 'Accept': 'application/json' } })
			.then(r => r.json())
			.then(data => {
				if (!data.success) return;
				const body = document.getElementById('gradebookBody');
				if (!body) return;
				body.innerHTML = data.students.map(st => buildStudentRow(st, data.course_id, data.assignment_types)).join('');
				// Update quick stats
				const stats = {
					students: document.querySelector('[data-stat="students"]'),
					assignments: document.querySelector('[data-stat="assignments"]'),
					classAvg: document.querySelector('[data-stat="class-avg"]'),
				};
				if (stats.students) stats.students.textContent = data.counts.students;
				if (stats.assignments) stats.assignments.textContent = data.counts.assignments;
				if (stats.classAvg) stats.classAvg.textContent = (parseFloat(data.class_avg)||0).toFixed(1) + '%';
			})
			.finally(() => { select.disabled = false; });
	}

	function buildStudentRow(st, courseId, assignmentTypes) {
		const order = Object.keys(assignmentTypes);
		const cells = order.map(type => {
			const g = st.grades[type];
			const val = g && g.grade !== null ? g.grade : '';
			const max = g ? g.max_points : assignmentTypes[type];
			return `<td class="grade-cell px-2 py-3 text-center">\n<input type="number" class="grade-input" data-student-id="${st.id}" data-course-id="${courseId}" data-assignment-type="${type}" value="${val}" min="0" max="${max}" placeholder="-" onchange="autoSaveGrade(this)">\n</td>`;
		}).join('');
		return `<tr class="student-row border-b border-gray-100">\n<td class="sticky-column px-4 py-3"><div class="flex items-center"><div><div class="font-medium text-gray-900">${st.first_name} ${st.last_name}</div><div class="text-sm text-gray-500">${st.email}</div></div></div></td>\n${cells}\n<td class="px-4 py-3 text-center"><div class="flex justify-center gap-1"><button class="text-blue-600 hover:text-blue-800 p-1" title="Email Student"><i class="fas fa-envelope"></i></button><button class="text-green-600 hover:text-green-800 p-1" title="View Details"><i class="fas fa-eye"></i></button><button class="text-yellow-600 hover:text-yellow-800 p-1" title="Add Comment"><i class="fas fa-comment"></i></button></div></td>\n</tr>`;
	}

	function filterStudents() {
		const search = document.getElementById('studentSearch');
		if (!search) return;
		const term = search.value.toLowerCase();
		document.querySelectorAll('.student-row').forEach(row => {
			const name = row.querySelector('.font-medium')?.textContent?.toLowerCase() || '';
			const email = row.querySelector('.text-gray-500')?.textContent?.toLowerCase() || '';
			row.style.display = (name.includes(term) || email.includes(term)) ? '' : 'none';
		});
	}

	function filterByGrade() {
		// Placeholder for future grade filtering logic
		console.log('Grade filter functionality');
	}

	function toggleView(view) {
		const tableView = document.getElementById('tableView');
		const analyticsView = document.getElementById('analyticsView');
		const tableBtn = document.getElementById('tableViewBtn');
		const analyticsBtn = document.getElementById('analyticsViewBtn');
		if (!tableView || !analyticsView || !tableBtn || !analyticsBtn) return;
		if (view === 'table') {
			tableView.classList.remove('hidden');
			analyticsView.classList.add('hidden');
			tableBtn.className = 'bg-gradient-to-r from-purple-600 to-purple-700 text-white px-3 py-2 rounded-lg text-sm font-medium w-full sm:w-auto';
			analyticsBtn.className = 'bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors w-full sm:w-auto';
		} else {
			tableView.classList.add('hidden');
			analyticsView.classList.remove('hidden');
			tableBtn.className = 'bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors w-full sm:w-auto';
			analyticsBtn.className = 'bg-gradient-to-r from-purple-600 to-purple-700 text-white px-3 py-2 rounded-lg text-sm font-medium w-full sm:w-auto';
		}
	}

	function toggleSelectAll() {
		const selectAllCheckbox = document.getElementById('selectAll');
		if (!selectAllCheckbox) return;
		document.querySelectorAll('.student-checkbox').forEach(cb => {
			cb.checked = selectAllCheckbox.checked;
		});
	}

	function toggleBulkActions() { console.log('Bulk actions functionality'); }
	function exportGrades() { console.log('Export grades functionality'); }
	function sortBy(column) { console.log('Sort by', column); }

	// Bind functions globally for Blade inline handlers
	Object.assign(window, {
		autoSaveGrade,
		changeCourse,
		filterStudents,
		filterByGrade,
		toggleView,
		toggleSelectAll,
		toggleBulkActions,
		exportGrades,
		sortBy
	});

	document.addEventListener('DOMContentLoaded', () => {
		changeCourse();
	});
})();

