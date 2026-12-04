<?php
/**
 * Title: Hero floating cards
 * Slug: feesbee/hero-floating-cards
 * Categories: feesbee-hero
 * Description: Hero diviso con screenshot e piccole schede "fluttuanti" (notifiche, numeri). Per home o pagine prodotto.
 * Keywords: feesbee, hero, floating, cards
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto grid max-w-7xl items-center gap-14 px-6 py-16 md:py-24 lg:grid-cols-2">
  <div>
    <h1 class="text-5xl leading-[1.02] font-extrabold md:text-6xl">La fattura parte. Tu torni <mark class="hl">al tuo lavoro</mark>.</h1>
    <p class="mt-6 max-w-xl text-lg leading-relaxed text-stone-text">Feesbee invia allo SDI, segue le notifiche e ti avvisa solo quando serve.</p>
    <div class="mt-8 flex flex-wrap gap-3"><a href="https://app.feesbee.com/register" class="btn-primary h-14 px-7 text-[17px]">Prova gratis 30 giorni</a><a href="/funzionalita/" class="btn-outline h-14 px-7 text-[17px]">Come funziona</a></div>
  </div>
  <div class="relative pb-10 pl-6">
    <div class="flex aspect-[4/3] items-center justify-center rounded-[22px] border border-line bg-sand text-muted">[Screenshot, 1200×900]</div>
    <div class="absolute -bottom-2 left-0 w-64 animate-float rounded-2xl border border-line bg-white p-4 shadow-[0_20px_50px_rgba(31,29,26,0.12)]">
      <p class="flex items-center gap-2 text-sm font-semibold"><span class="size-2.5 animate-pulse-soft rounded-full bg-ok-fg" aria-hidden="true"></span>Fattura 46/2026 consegnata</p>
      <p class="mt-1 text-xs text-muted">Ricevuta SDI disponibile · esempio</p>
    </div>
    <div class="absolute top-6 -right-2 animate-float rounded-2xl [animation-delay:-3s] bg-ink p-4 text-paper shadow-[0_20px_50px_rgba(31,29,26,0.2)]">
      <p class="text-xs text-muted-dark">Da mettere da parte per le tasse</p>
      <p class="mt-1 text-2xl font-extrabold text-honey-400">[1.950 €]</p>
    </div>
  </div>
</section>
<!-- /wp:html -->
