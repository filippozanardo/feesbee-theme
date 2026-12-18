import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';
import fs from 'node:fs';
import path from 'node:path';

const HOT_FILE = path.resolve(import.meta.dirname, 'dist/hot');

/**
 * Scrive dist/hot con l'URL del dev server: PHP (Feesbee\Assets\Vite) lo legge
 * e carica gli asset da Vite con HMR invece che dal manifest.
 */
const wordpressHotFile = () => ({
  name: 'feesbee-hot-file',
  configureServer(server) {
    server.httpServer?.once('listening', () => {
      const { port } = server.httpServer.address();
      const host = server.config.server.origin ?? `http://localhost:${port}`;
      fs.mkdirSync(path.dirname(HOT_FILE), { recursive: true });
      fs.writeFileSync(HOT_FILE, host);
    });
    // Ricarica completa quando cambia un template PHP o un block.json
    server.watcher.add(['**/*.php', 'blocks/**/block.json']);
    server.watcher.on('change', (file) => {
      if (file.endsWith('.php') || file.endsWith('block.json')) {
        server.ws.send({ type: 'full-reload', path: '*' });
      }
    });
    const clean = () => { fs.rmSync(HOT_FILE, { force: true }); process.exit(); };
    process.on('SIGINT', clean);
    process.on('SIGTERM', clean);
  },
});

export default defineConfig({
  base: './',
  plugins: [tailwindcss(), wordpressHotFile()],
  build: {
    outDir: 'dist',
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: {
        app: 'assets/js/app.js',
        style: 'assets/css/app.css',
        editor: 'assets/css/editor.css',
        // Font opzionali: un file per font, caricato solo se scelto nelle Impostazioni.
        'font-inter': 'assets/css/fonts/inter.css',
        'font-manrope': 'assets/css/fonts/manrope.css',
        'font-dm-sans': 'assets/css/fonts/dm-sans.css',
        'font-figtree': 'assets/css/fonts/figtree.css',
      },
    },
  },
  server: {
    port: 5173,
    strictPort: true,
    cors: true,
    origin: 'http://localhost:5173',
    watch: { ignored: ['**/vendor/**', '**/node_modules/**'] },
  },
});
