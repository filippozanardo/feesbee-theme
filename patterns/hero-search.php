<?php
/**
 * Title: Hero search
 * Slug: feesbee/hero-search
 * Categories: feesbee-hero
 * Description: Titolo con barra di ricerca. Per centro assistenza, FAQ, guide, glossario.
 * Keywords: feesbee, hero, search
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
