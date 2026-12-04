/**
 * Tema chiaro/scuro (come nella libreria): classe .dark su <html>.
 * La scelta del pulsante [data-theme-toggle] resta salvata in localStorage (chiave fb-theme);
 * senza scelta il sito segue il sistema, anche se cambia mentre la pagina è aperta.
 * Lo script in <head> (Feesbee\Setup\ColorScheme) applica la classe prima del primo disegno.
 */
(() => {
  const KEY = 'fb-theme';
  const root = document.documentElement;
  const toggles = [...document.querySelectorAll('[data-theme-toggle]')];

  const sync = () => {
    const dark = root.classList.contains('dark');
    toggles.forEach(b => {
      b.setAttribute('aria-pressed', String(dark));
      if (b.hasAttribute('aria-label')) {
        b.setAttribute('aria-label', dark ? (b.dataset.labelLight || 'Tema chiaro') : (b.dataset.labelDark || 'Tema scuro'));
      }
    });
  };

  toggles.forEach(b => b.addEventListener('click', () => {
    const dark = !root.classList.contains('dark');
    root.classList.toggle('dark', dark);
    try { localStorage.setItem(KEY, dark ? 'dark' : 'light'); } catch { /* storage non disponibile */ }
    sync();
  }));

  matchMedia('(prefers-color-scheme: dark)').addEventListener?.('change', (e) => {
    let saved = null;
    try { saved = localStorage.getItem(KEY); } catch { /* storage non disponibile */ }
    if (!saved) { root.classList.toggle('dark', e.matches); sync(); }
  });

  sync();
})();
