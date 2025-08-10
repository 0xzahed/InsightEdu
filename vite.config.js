import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // Page-specific JS entries
                'resources/js/pages/exams-index.js',
                'resources/js/pages/exams-take.js',
                'resources/js/pages/gradebook-student.js',
                'resources/js/pages/gradebook-index.js',
                'resources/js/pages/assignment-show.js',
                'resources/js/dashboard.js',
                'resources/js/pages/students-index.js',
                'resources/js/pages/exams-attempts.js',
                'resources/js/pages/exams-attempt-show.js',
                'resources/js/pages/exams-edit.js',
                'resources/js/pages/exams-create.js',
                'resources/js/pages/assignments-create-simple.js',
                'resources/js/pages/announcements-create.js',
                'resources/js/pages/assignments-index.js',
                'resources/js/pages/announcements-index.js',
                'resources/js/pages/profile-instructor-settings.js',
                'resources/js/pages/profile-student-settings.js',
                'resources/js/pages/assignments-create.js',
                'resources/js/pages/assignments-edit.js',
                'resources/js/pages/assignments-submit.js',
                'resources/js/pages/dashboard-student.js',
                'resources/js/pages/dashboard-instructor.js',
                'resources/js/pages/courses-view.js',
                'resources/js/pages/courses-details.js',
                'resources/js/pages/courses-enrollment.js',
                // Auth pages
                'resources/js/pages/auth-login.js',
                'resources/js/pages/auth-registration.js',
                'resources/js/pages/auth-forgot-password.js',
                'resources/js/pages/auth-reset-password.js',
                'resources/js/pages/auth-verify-email.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
