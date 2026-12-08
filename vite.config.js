
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { VitePWA } from 'vite-plugin-pwa';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),

        VitePWA({
            registerType: 'autoUpdate',
             scope: '/',
            buildBase: '/build/',
           workbox: {
                    navigateFallback: null,

         globPatterns: [
        '**/*.{js,css,html,ico,png,svg,webmanifest,xlsx}'
    ],

    maximumFileSizeToCacheInBytes: 5 * 1024 * 1024,
},

            manifest: {
                name: 'FDTNexa',
                short_name: 'FDTNexa',
                description: 'Professional field density testing and geotechnical engineering calculations.',
                theme_color: '#0B1220',
                background_color: '#0B1220',
                display: 'standalone',
                start_url: '/',
                scope: '/',
                icons: [
    {
        src: '/images/fdtnexa-pwa-192.png',
        sizes: '192x192',
        type: 'image/png',
        purpose: 'any',
    },
    {
        src: '/images/fdtnexa-pwa-512.png',
        sizes: '512x512',
        type: 'image/png',
        purpose: 'any',
    },
],
            },
        }),
    ],
});
