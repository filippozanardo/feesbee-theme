<?php
/**
 * Title: Pagina — Blog / guide
 * Slug: feesbee/pagina-blog
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-minimal, article-featured, article-list, cta-email.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 pt-10 pb-12 md:pt-14">
  <nav aria-label="Percorso" class="text-sm text-muted"><ol class="flex flex-wrap gap-2"><li><a href="/" class="hover:text-ink">Home</a></li><li aria-hidden="true">/</li><li aria-current="page" class="text-ink">Guide e aggiornamenti</li></ol></nav>
  <h1 class="mt-10 max-w-4xl text-4xl leading-[1.04] font-extrabold md:text-6xl">Guide e aggiornamenti</h1>
  <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-text md:text-xl">Novità di Feesbee e guide pratiche sulla fatturazione elettronica.</p>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-10">
  <a href="[link articolo]" class="grid overflow-hidden rounded-[24px] border border-line bg-white hover:border-ink md:grid-cols-2">
    <div class="flex aspect-[4/3] items-center justify-center bg-honey-100 text-honey-800 md:aspect-auto">[Immagine di copertina, 1200×900]</div>
    <div class="flex flex-col justify-center p-8 md:p-12">
      <p class="text-sm text-muted">Guida · 3 min · <time datetime="2026-04-02">2 aprile 2026</time></p>
      <h2 class="mt-4 text-3xl leading-tight font-bold md:text-4xl">Software fatturazione elettronica: come scegliere quello giusto</h2>
      <p class="mt-4 text-lg text-stone-text">[Estratto di una o due righe.]</p>
      <span class="mt-6 font-semibold underline underline-offset-4">Leggi la guida</span>
    </div>
  </a>
</section>
<!-- /wp:html -->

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

<!-- wp:html -->
<section class="px-6 py-20">
  <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-8 rounded-2xl border border-line bg-white p-8 md:p-10">
    <div class="max-w-md"><h2 class="text-2xl font-bold md:text-3xl">Guide e novità, una volta al mese</h2><p class="mt-2 text-stone-text">Scadenze fiscali, novità di Feesbee e guide pratiche. Niente spam.</p></div>
    <form action="[ACTION NEWSLETTER]" method="post" class="flex w-full max-w-md flex-wrap gap-3" data-form>
      <label for="ce-email" class="sr-only">La tua email</label>
      <input id="ce-email" name="email" type="email" autocomplete="email" required placeholder="nome@esempio.it" class="min-h-12 min-w-0 flex-1 rounded-full border border-line bg-paper px-5 text-base">
      <button type="submit" class="btn-dark">Iscriviti</button>
      <p hidden tabindex="-1" class="w-full rounded-xl bg-ok-bg px-4 py-3 text-sm font-semibold text-ok-fg" data-form-ok>Fatto! Controlla la tua email per confermare.</p>
    </form>
  </div>
</section>
<!-- /wp:html -->
