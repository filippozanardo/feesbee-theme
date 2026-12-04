<?php
/**
 * Title: Pricing cards
 * Slug: feesbee/pricing-cards
 * Categories: feesbee-prezzi
 * Description: Tre piani con selettore mensile/annuale. Prezzi reali di feesbee.com.
 * Keywords: feesbee, pricing, cards
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="bg-sand px-6 py-24">
  <div class="mx-auto max-w-7xl">
    <div class="flex flex-wrap items-end justify-between gap-6">
      <div><h2 class="text-4xl font-bold md:text-5xl">Prezzi chiari, <mark class="hl">niente sorprese</mark></h2><p class="mt-3 text-lg text-stone-text">30 giorni gratis su ogni piano. Prezzi IVA esclusa.</p></div>
      <div class="inline-flex rounded-full border border-line bg-white p-1" role="group" aria-label="Periodo di fatturazione">
        <button type="button" class="min-h-11 rounded-full px-5 font-semibold aria-pressed:bg-ink aria-pressed:text-white" aria-pressed="true" data-billing="monthly">Mensile</button>
        <button type="button" class="min-h-11 rounded-full px-5 font-semibold aria-pressed:bg-ink aria-pressed:text-white" aria-pressed="false" data-billing="yearly">Annuale</button>
      </div>
    </div>
    <div class="mt-10 grid gap-4 lg:grid-cols-3">
      <div class="card flex flex-col p-8">
        <h3 class="text-xl font-bold">Basic</h3><p class="mt-2 text-stone-text">Per freelance e professionisti che vogliono fatturare senza pensieri.</p>
        <p class="mt-6"><span class="text-5xl font-extrabold tracking-tightest" data-price-monthly="4,99 €" data-price-yearly="53,99 €">4,99 €</span> <span class="text-muted" data-period>/ mese</span></p>
        <a href="https://app.feesbee.com/register" class="btn-dark mt-6">Prova gratis</a>
        <ul class="mt-7 space-y-2.5 text-[15px]"><li class="font-semibold">130 fatture</li><li>Preventivi, ordini, proforma, DDT</li><li>Clienti e fornitori</li><li>Report e simulazione imposte</li></ul>
      </div>
      <div data-brut class="relative flex flex-col rounded-2xl bg-ink p-8 text-paper">
        <span class="pill absolute -top-3 left-8 bg-honey-500 text-on-honey">[Il più scelto]</span>
        <h3 class="text-xl font-bold">Premium</h3><p class="mt-2 text-muted-dark">Per chi vuole controllare anche costi e ricavi.</p>
        <p class="mt-6"><span class="text-5xl font-extrabold tracking-tightest" data-price-monthly="12,99 €" data-price-yearly="136,99 €">12,99 €</span> <span class="text-muted-dark" data-period>/ mese</span></p>
        <a href="https://app.feesbee.com/register" class="btn-primary mt-6">Prova gratis</a>
        <ul class="mt-7 space-y-2.5 text-[15px]"><li class="font-semibold">260 fatture</li><li>Tutto quello che c'è in Basic</li><li>[Cosa aggiunge]</li></ul>
      </div>
      <div class="card flex flex-col p-8">
        <h3 class="text-xl font-bold">Advanced</h3><p class="mt-2 text-stone-text">Per aziende che vogliono strumenti avanzati.</p>
        <p class="mt-6"><span class="text-5xl font-extrabold tracking-tightest" data-price-monthly="21,99 €" data-price-yearly="223,99 €">21,99 €</span> <span class="text-muted" data-period>/ mese</span></p>
        <a href="https://app.feesbee.com/register" class="btn-dark mt-6">Prova gratis</a>
        <ul class="mt-7 space-y-2.5 text-[15px]"><li class="font-semibold">800 fatture</li><li>Tutto quello che c'è in Premium</li><li>[Cosa aggiunge]</li></ul>
      </div>
    </div>
  </div>
</section>
<!-- /wp:html -->
