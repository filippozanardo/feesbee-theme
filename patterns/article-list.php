<?php
/**
 * Title: Article list
 * Slug: feesbee/article-list
 * Categories: feesbee-contenuti
 * Description: Elenco articoli con filtro per categoria e paginazione. Per l'archivio del blog.
 * Keywords: feesbee, article, list
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-10">
  <div class="flex flex-wrap gap-2" role="group" aria-label="Filtra per categoria">
    <button type="button" class="min-h-11 rounded-full border border-line px-4 font-semibold aria-pressed:border-ink aria-pressed:bg-ink aria-pressed:text-white" aria-pressed="true" data-filter="all">Tutti</button>
    <button type="button" class="min-h-11 rounded-full border border-line px-4 font-semibold aria-pressed:border-ink aria-pressed:bg-ink aria-pressed:text-white" aria-pressed="false" data-filter="guide">Guide</button>
    <button type="button" class="min-h-11 rounded-full border border-line px-4 font-semibold aria-pressed:border-ink aria-pressed:bg-ink aria-pressed:text-white" aria-pressed="false" data-filter="novita">Novità</button>
    <button type="button" class="min-h-11 rounded-full border border-line px-4 font-semibold aria-pressed:border-ink aria-pressed:bg-ink aria-pressed:text-white" aria-pressed="false" data-filter="fisco">Fisco</button>
  </div>
  <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <a href="[link]" class="card flex flex-col p-6 hover:border-ink" data-category="guide"><span class="text-sm text-muted">Guida · 2 min</span><h3 class="mt-3 text-lg leading-snug font-bold">Fattura elettronica e PDF: differenze e cosa cambia davvero</h3><span class="mt-auto pt-6 font-semibold text-honey-700">Leggi →</span></a>
    <a href="[link]" class="card flex flex-col p-6 hover:border-ink" data-category="guide"><span class="text-sm text-muted">Guida · 2 min</span><h3 class="mt-3 text-lg leading-snug font-bold">Fattura elettronica a privati senza partita IVA: come fare</h3><span class="mt-auto pt-6 font-semibold text-honey-700">Leggi →</span></a>
    <a href="[link]" class="card flex flex-col p-6 hover:border-ink" data-category="fisco"><span class="text-sm text-muted">Fisco · 3 min</span><h3 class="mt-3 text-lg leading-snug font-bold">Reverse charge: cos'è e come funziona (spiegato semplice)</h3><span class="mt-auto pt-6 font-semibold text-honey-700">Leggi →</span></a>
    <a href="[link]" class="card flex flex-col p-6 hover:border-ink" data-category="fisco"><span class="text-sm text-muted">Fisco · 2 min</span><h3 class="mt-3 text-lg leading-snug font-bold">Scadenze fatturazione elettronica: quando inviare e cosa controllare</h3><span class="mt-auto pt-6 font-semibold text-honey-700">Leggi →</span></a>
    <a href="[link]" class="card flex flex-col p-6 hover:border-ink" data-category="guide"><span class="text-sm text-muted">Guida · 3 min</span><h3 class="mt-3 text-lg leading-snug font-bold">Come gestire le fatture passive: guida semplice e pratica</h3><span class="mt-auto pt-6 font-semibold text-honey-700">Leggi →</span></a>
    <a href="[link]" class="card flex flex-col p-6 hover:border-ink" data-category="novita"><span class="text-sm text-muted">Novità · 1 min</span><h3 class="mt-3 text-lg leading-snug font-bold">[Titolo di una novità del prodotto]</h3><span class="mt-auto pt-6 font-semibold text-honey-700">Leggi →</span></a>
  </div>
  <nav aria-label="Pagine" class="mt-12 flex justify-center gap-2">
    <a href="#" aria-current="page" class="flex size-11 items-center justify-center rounded-full bg-ink font-semibold text-white">1</a>
    <a href="[?page=2]" class="flex size-11 items-center justify-center rounded-full border border-line font-semibold hover:border-ink">2</a>
    <a href="[?page=2]" class="flex min-h-11 items-center rounded-full border border-line px-4 font-semibold hover:border-ink">Successiva →</a>
  </nav>
</section>
<!-- /wp:html -->
