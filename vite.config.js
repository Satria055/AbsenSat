import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from 'path';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            // Memaksa vite merujuk ke 'jquery' setiap kali ada yang panggil '$'
            '$': 'jquery',
            'jQuery': 'jquery',
            '~': path.resolve(__dirname, 'node_modules'),
        },
    },
});