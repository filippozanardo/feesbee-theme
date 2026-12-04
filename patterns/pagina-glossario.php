<?php
/**
 * Title: Pagina — Glossario
 * Slug: feesbee/pagina-glossario
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-search, glossary, cta-band.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="bg-honey-50 px-6 pt-10 pb-16 md:pt-14">
  <div class="mx-auto max-w-3xl text-center">
    <h1 class="text-4xl leading-[1.04] font-extrabold md:text-6xl">Come possiamo aiutarti?</h1>
    <p class="mt-4 text-lg text-stone-text">Cerca tra domande frequenti, guide e tutorial.</p>
    <form action="[/cerca]" method="get" role="search" class="mt-8 flex gap-2 rounded-full border border-line bg-white p-1.5 shadow-[0_10px_40px_rgba(31,29,26,0.06)]">
      <label for="hs-q" class="sr-only">Cerca</label>
      <input id="hs-q" name="q" type="search" placeholder="Es. fattura scartata, nota di credito, bollo…" class="min-h-12 min-w-0 flex-1 rounded-full px-5 text-base outline-none" data-faq-search>
      <button type="submit" class="btn-dark">Cerca</button>
    </form>
    <p class="mt-4 text-sm text-muted">Più cercati: <a href="#" class="underline">fattura scartata</a> · <a href="#" class="underline">forfettario e bollo</a> · <a href="#" class="underline">migrazione dati</a></p>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-5xl px-6 py-16">
  <nav aria-label="Indice alfabetico" class="flex flex-wrap gap-1.5">
    <a href="#g-b" class="flex size-10 items-center justify-center rounded-lg border border-line font-bold hover:border-ink">B</a>
    <a href="#g-c" class="flex size-10 items-center justify-center rounded-lg border border-line font-bold hover:border-ink">C</a>
    <a href="#g-n" class="flex size-10 items-center justify-center rounded-lg border border-line font-bold hover:border-ink">N</a>
    <a href="#g-r" class="flex size-10 items-center justify-center rounded-lg border border-line font-bold hover:border-ink">R</a>
    <a href="#g-s" class="flex size-10 items-center justify-center rounded-lg border border-line font-bold hover:border-ink">S</a>
  </nav>
  <dl class="mt-10 space-y-10">
    <div id="g-b" class="scroll-mt-28"><p class="text-4xl font-extrabold text-honey-700" aria-hidden="true">B</p><div class="mt-4 border-t border-line pt-4"><dt class="text-xl font-bold">Bollo virtuale</dt><dd class="mt-2 leading-relaxed text-stone-text">[Definizione verificata, 2-3 righe.] <a href="[link]" class="font-semibold text-ink underline">Approfondisci</a></dd></div></div>
    <div id="g-c" class="scroll-mt-28"><p class="text-4xl font-extrabold text-honey-700" aria-hidden="true">C</p><div class="mt-4 border-t border-line pt-4"><dt class="text-xl font-bold">Codice destinatario</dt><dd class="mt-2 leading-relaxed text-stone-text">[Definizione verificata.]</dd></div></div>
    <div id="g-n" class="scroll-mt-28"><p class="text-4xl font-extrabold text-honey-700" aria-hidden="true">N</p><div class="mt-4 border-t border-line pt-4"><dt class="text-xl font-bold">Natura IVA</dt><dd class="mt-2 leading-relaxed text-stone-text">[Definizione verificata.]</dd></div><div class="mt-4 border-t border-line pt-4"><dt class="text-xl font-bold">Nota di credito</dt><dd class="mt-2 leading-relaxed text-stone-text">[Definizione verificata.]</dd></div></div>
    <div id="g-r" class="scroll-mt-28"><p class="text-4xl font-extrabold text-honey-700" aria-hidden="true">R</p><div class="mt-4 border-t border-line pt-4"><dt class="text-xl font-bold">Reverse charge</dt><dd class="mt-2 leading-relaxed text-stone-text">[Definizione verificata.]</dd></div><div class="mt-4 border-t border-line pt-4"><dt class="text-xl font-bold">Ritenuta d'acconto</dt><dd class="mt-2 leading-relaxed text-stone-text">[Definizione verificata.]</dd></div></div>
    <div id="g-s" class="scroll-mt-28"><p class="text-4xl font-extrabold text-honey-700" aria-hidden="true">S</p><div class="mt-4 border-t border-line pt-4"><dt class="text-xl font-bold">SDI (Sistema di Interscambio)</dt><dd class="mt-2 leading-relaxed text-stone-text">[Definizione verificata.]</dd></div><div class="mt-4 border-t border-line pt-4"><dt class="text-xl font-bold">Split payment</dt><dd class="mt-2 leading-relaxed text-stone-text">[Definizione verificata.]</dd></div></div>
  </dl>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="px-6 py-24">
  <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[28px] bg-ink px-8 py-16 text-center text-paper md:py-20">
    <svg class="pointer-events-none absolute -right-8 -bottom-24 h-96 w-auto fill-honey-500 opacity-[.07]" viewBox="-2 -2 62 145" aria-hidden="true"><path d="M52,.29C46.13,8.71,6.58,65.66,3,71.72c-3.9,6.54-3.83,13.55-.55,22.07s26,46.89,27.89,46.81,14.47-36.68,17.94-45.42c3.57-9-1.25-19.49-3.3-23.07a.83.83,0,0,0-1.44,0C40.42,77.55,28.75,98.23,27.35,100s-5-5.16-5.81-7.47C19.6,86.85,19.79,84.48,21,82.1c3-6,24.71-36.18,33-48.32C61.09,23.31,55,5.2,53.17.43A.68.68,0,0,0,52,.29Z"/></svg>
    <h2 class="mx-auto max-w-3xl text-4xl leading-[1.05] font-extrabold md:text-6xl">La <mark class="hl hl-dark">prossima fattura</mark>, falla con Feesbee.</h2>
    <p class="mx-auto mt-4 max-w-xl text-lg text-muted-dark">30 giorni gratis, nessuna carta richiesta.</p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
      <a href="https://app.feesbee.com/register" class="btn-primary h-14 px-8 text-[17px]">Prova gratis 30 giorni</a>
      <a href="/prezzi/" class="btn h-14 border-[1.5px] border-ink-700 px-8 text-[17px] text-paper hover:border-paper">Vedi i prezzi</a>
    </div>
  </div>
</section>
<!-- /wp:html -->
