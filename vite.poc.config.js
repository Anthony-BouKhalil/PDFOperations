import { defineConfig } from 'vite';

export default defineConfig({
    base: './',
    publicDir: false,
    build: {
        outDir: 'poc/dist/assets',
        rollupOptions: {
            input: 'resources/js/pdf-workspace.js',
            output: {
                entryFileNames: 'pdf-workspace.js',
                chunkFileNames: 'chunks/[name]-[hash].js',
                assetFileNames: '[name]-[hash][extname]',
            },
        },
    },
});