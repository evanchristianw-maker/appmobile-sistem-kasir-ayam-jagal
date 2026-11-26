import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

const frontendRoot = path.dirname(fileURLToPath(import.meta.url));

export default defineConfig({
    resolve: {
        alias: {
            '@': path.resolve(frontendRoot, 'src/js'),
        },
    },
    plugins: [
        laravel({
            input: 'src/js/app.js',
            publicDirectory: '../backend/public',
            buildDirectory: 'build',
            refresh: [
                '../backend/resources/views/**',
                '../backend/routes/**',
                'src/**',
            ],
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
});
