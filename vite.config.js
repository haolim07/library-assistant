
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/library.css',
                'resources/css/auth.css',
                'resources/js/app.js',
                'resources/css/account.css',
                'resources/js/account.js',
                'resources/css/admin.css',
                'resources/css/knowledge.css',
                'resources/js/knowledge.js',
                'resources/css/documents.css',
                'resources/js/documents.js',
            ],
            refresh: true,
        }),
    ],
});


