import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/dashboard.js',
                'resources/js/login.js',
                'resources/js/register.js',
                'resources/js/service-detail.js',
                'resources/js/team-by-role.js',
                'resources/js/team-detail.js',
                'resources/js/user.js'
            ],
            refresh: true,
        }),
    ],
});
