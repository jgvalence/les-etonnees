import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin';
import { wordpressPlugin } from '@roots/vite-plugin';

export default defineConfig({
  base: '/app/themes/etonnes-theme/public/build/',
  server: {
    host: 'localhost',
  },
  plugins: [
    tailwindcss(),
    laravel({
      input: [
        'resources/styles/app.css',
        'resources/scripts/app.js',
      ],
      refresh: true,
    }),
    wordpressPlugin(),
  ],
  resolve: {
    alias: {
      '@scripts': '/resources/scripts',
      '@styles': '/resources/styles',
    },
  },
});
