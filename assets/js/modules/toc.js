/**
 * Indice automatico degli articoli: riempie [data-toc] con gli H2 del testo (.prose).
 * Se non ci sono H2, nasconde la colonna.
 */
const toc = document.querySelector('[data-toc]');
const headings = [...document.querySelectorAll('.prose h2')];

if (toc) {
  if (headings.length === 0) {
    toc.closest('aside')?.remove();
  } else {
    headings.forEach((h, i) => {
      h.id ||= `${h.textContent.trim().toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'sezione'}-${i}`;
      const li = document.createElement('li');
      const a = document.createElement('a');
      a.href = `#${h.id}`;
      a.className = 'hover:text-ink';
      a.textContent = h.textContent;
      li.append(a);
      toc.append(li);
    });
  }
}
