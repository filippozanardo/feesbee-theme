/**
 * Selettore di stile ([data-style-switcher], come nella libreria): normale / neobrutale leggero / pesante.
 * Mette brut-light o brut-heavy su <html> e salva la scelta (localStorage, chiave fb-style).
 * Senza scelta vale lo stile delle impostazioni (data-default-style). Lo script in <head>
 * (Feesbee\Setup\ColorScheme) riapplica la scelta prima del primo disegno.
 */
(() => {
  const switcher = document.querySelector('[data-style-switcher]');
  if (!switcher) return;

  const KEY = 'fb-style';
  const root = document.documentElement;
  const buttons = [...switcher.querySelectorAll('[data-style]')];

  const apply = (style) => {
    root.classList.remove('brut-light', 'brut-heavy');
    if (style === 'light' || style === 'heavy') root.classList.add('brut-' + style);
    buttons.forEach(b => b.setAttribute('aria-pressed', String(b.dataset.style === style)));
  };

  let current = switcher.dataset.defaultStyle || 'normal';
  try { current = localStorage.getItem(KEY) || current; } catch { /* storage non disponibile */ }
  apply(current);

  buttons.forEach(b => b.addEventListener('click', () => {
    apply(b.dataset.style);
    try { localStorage.setItem(KEY, b.dataset.style); } catch { /* storage non disponibile */ }
  }));
})();
