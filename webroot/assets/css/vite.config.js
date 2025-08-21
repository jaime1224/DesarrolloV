
// vite.config.js
import { defineConfig } from 'vite';
import path from 'path';

export default defineConfig({
  root: 'webroot/assets',
  build: {
    outDir: '../build',
    emptyOutDir: true,
    rollupOptions: {
      input: {
        app: path.resolve(__dirname, 'webroot/assets/css/app.scss'),
      },
      output: {
        assetFileNames: `css/[name].[hash].css`,
        entryFileNames: `js/[name].[hash].js`,
      },
    },
  },
  css: {
    preprocessorOptions: {
      scss: {
        additionalData: '',
      },
    },
  },
});
