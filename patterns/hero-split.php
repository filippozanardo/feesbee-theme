<?php
/**
 * Title: Hero split
 * Slug: feesbee/hero-split
 * Categories: feesbee-hero
 * Description: Titolo a sinistra, anteprima del pannello a destra. Per pagine funzionalità e target.
 * Keywords: feesbee, hero, split
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto grid max-w-7xl items-center gap-12 px-6 pt-10 pb-20 md:pt-16 lg:grid-cols-[1fr_1.1fr]">
  <div>
    <nav aria-label="Percorso" class="text-sm text-muted"><ol class="flex flex-wrap gap-2"><li><a href="/" class="hover:text-ink">Home</a></li><li aria-hidden="true">/</li><li><a href="/funzionalita/" class="hover:text-ink">Funzionalità</a></li><li aria-hidden="true">/</li><li aria-current="page" class="text-ink">Fatture attive</li></ol></nav>
    <p class="eyebrow mt-8">Fatturazione</p>
    <h1 class="mt-4 text-4xl leading-[1.04] font-extrabold md:text-6xl">Crea e invia fatture elettroniche <mark class="hl">senza complicazioni</mark></h1>
    <p class="mt-6 max-w-xl text-lg leading-relaxed text-stone-text">Dalla bozza all'invio allo SDI, tutto dalla stessa schermata: compili i dati, controlli i totali e trasmetti la fattura senza passaggi in più.</p>
    <div class="mt-8 flex flex-wrap gap-3">
      <a href="https://app.feesbee.com/register" class="btn-primary h-14 px-7 text-[17px]">Prova gratis 30 giorni</a>
      <a href="/prezzi/" class="btn-outline h-14 px-7 text-[17px]">Vedi i prezzi</a>
    </div>
  </div>
  <div class="overflow-hidden rounded-[22px] border border-line bg-white shadow-[0_40px_100px_rgba(31,29,26,0.12)]">
    <div class="flex items-center gap-2 border-b border-line bg-sand px-4 py-3" aria-hidden="true"><span class="size-3 rounded-full bg-line"></span><span class="size-3 rounded-full bg-line"></span><span class="size-3 rounded-full bg-line"></span></div>
    <div class="p-5">
      <div class="flex items-center justify-between"><p class="text-lg font-bold">Fatture attive</p><span class="rounded-lg bg-honey-500 px-3 py-2 text-sm font-bold text-on-honey">+ Nuova</span></div>
      <ul class="mt-4 divide-y divide-sand-2 text-sm">
        <li class="flex items-center justify-between gap-4 py-3"><span class="font-medium">47/2026 · [Cliente PA]</span><span class="pill bg-err-bg text-err-fg">Da controllare</span></li>
        <li class="flex items-center justify-between gap-4 py-3"><span class="font-medium">46/2026 · [Studio cliente]</span><span class="pill bg-ok-bg text-ok-fg">Consegnata</span></li>
        <li class="flex items-center justify-between gap-4 py-3"><span class="font-medium">45/2026 · [Cliente privato]</span><span class="pill bg-honey-100 text-honey-800">In attesa SDI</span></li>
        <li class="flex items-center justify-between gap-4 py-3"><span class="font-medium">44/2026 · [Azienda cliente]</span><span class="pill bg-ok-bg text-ok-fg">Consegnata</span></li>
      </ul>
      <p class="mt-3 text-xs text-muted">Dati di esempio. Sostituisci con uno screenshot reale se preferisci.</p>
    </div>
  </div>
</section>
<!-- /wp:html -->
