<?php
/**
 * Title: Pricing estimator
 * Slug: feesbee/pricing-estimator
 * Categories: feesbee-prezzi
 * Description: "Quale piano fa per me?": slider sulle fatture all'anno che suggerisce il piano.
 * Keywords: feesbee, pricing, estimator
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-4xl px-6 py-20">
  <div class="rounded-[24px] border border-line bg-white p-6 md:p-10" data-plan-estimator>
    <h2 class="text-3xl font-bold">Quale piano fa per te?</h2>
    <label for="pe-n" class="mt-6 block font-semibold">Quante fatture emetti all'anno? <output for="pe-n" class="ml-2 text-honey-700" data-plan-count>100</output></label>
    <input id="pe-n" type="range" min="0" max="1000" step="10" value="100" class="mt-4 w-full accent-[#1F1D1A]" data-plan-range>
    <div class="mt-8 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-sand p-6">
      <div><p class="text-sm text-muted">Ti consigliamo</p><p class="text-3xl font-extrabold" data-plan-name>Basic</p><p class="text-stone-text" data-plan-note>Fino a 130 fatture</p></div>
      <p class="text-right"><span class="text-4xl font-extrabold tracking-tightest" data-plan-price>4,99 €</span><span class="block text-sm text-muted">al mese + IVA</span></p>
    </div>
    <!-- Piani letti da JS: modifica qui -->
    <script type="application/json" data-plan-table>[{"name":"Basic","max":130,"price":"4,99 €"},{"name":"Premium","max":260,"price":"12,99 €"},{"name":"Advanced","max":800,"price":"21,99 €"}]</script>
    <p class="mt-4 text-sm text-muted" data-plan-over hidden>Oltre 800 fatture? <a href="/contatti/" class="font-semibold text-ink underline">Scrivici</a> per un piano su misura.</p>
  </div>
</section>
<!-- /wp:html -->
