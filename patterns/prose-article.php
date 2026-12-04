<?php
/**
 * Title: Prose article
 * Slug: feesbee/prose-article
 * Categories: feesbee-contenuti
 * Description: Corpo di un articolo/guida con indice laterale, testo tipografico e autore.
 * Keywords: feesbee, prose, article
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<article class="mx-auto grid max-w-7xl gap-12 px-6 pb-20 lg:grid-cols-[220px_1fr]">
  <nav aria-label="Indice" class="hidden text-sm lg:sticky lg:top-28 lg:block lg:self-start">
    <p class="font-bold">In questa guida</p>
    <ol class="mt-4 space-y-2 text-stone-text"><li><a href="#perche" class="hover:text-ink">Perché viene scartata</a></li><li><a href="#cosa-fare" class="hover:text-ink">Cosa fare subito</a></li><li><a href="#evitare" class="hover:text-ink">Come evitarlo</a></li></ol>
  </nav>
  <div class="prose prose-lg prose-feesbee max-w-3xl">
    <p class="lead">[Paragrafo d'apertura: il problema in due frasi e cosa trova chi legge.]</p>
    <h2 id="perche">Perché una fattura viene scartata</h2>
    <p>[Testo. Usa paragrafi brevi, elenchi e tabelle quando aiutano.]</p>
    <ul><li>[Punto]</li><li>[Punto]</li><li>[Punto]</li></ul>
    <h2 id="cosa-fare">Cosa fare subito</h2>
    <p>[Testo.]</p>
    <blockquote>[Nota importante o citazione normativa.]</blockquote>
    <h2 id="evitare">Come evitarlo la prossima volta</h2>
    <p>[Testo.]</p>
    <div class="not-prose mt-10 flex items-center gap-4 border-t border-line pt-6">
      <span class="flex size-12 items-center justify-center rounded-full bg-ink font-extrabold text-honey-400" aria-hidden="true">[FZ]</span>
      <div><p class="font-semibold">[Autore]</p><p class="text-sm text-muted">Aggiornato il <time datetime="2026-12-02">[2 dicembre 2026]</time></p></div>
    </div>
  </div>
</article>
<!-- /wp:html -->
