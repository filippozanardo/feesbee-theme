<?php
/**
 * Title: Pagina — Scadenzario fiscale
 * Slug: feesbee/pagina-scadenzario
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-minimal, deadlines, callouts, cta-newsletter-dark.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 pt-10 pb-12 md:pt-14">
  <nav aria-label="Percorso" class="text-sm text-muted"><ol class="flex flex-wrap gap-2"><li><a href="/" class="hover:text-ink">Home</a></li><li aria-hidden="true">/</li><li aria-current="page" class="text-ink">Scadenzario</li></ol></nav>
  <h1 class="mt-10 max-w-4xl text-4xl leading-[1.04] font-extrabold md:text-6xl">Scadenze fiscali per partite IVA</h1>
  <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-text md:text-xl">Le scadenze del mese, spiegate semplici. Aggiornate da fonti ufficiali.</p>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-5xl px-6 py-16">
  <div class="flex flex-wrap items-end justify-between gap-4"><h2 class="text-3xl font-bold md:text-4xl">Scadenze di [mese anno]</h2><a href="[archivio]" class="font-semibold underline underline-offset-4">Mesi precedenti</a></div>
  <ol class="mt-8 space-y-3">
    <li class="grid gap-4 rounded-2xl border border-line bg-white p-5 sm:grid-cols-[90px_1fr_auto] sm:items-center"><p class="text-center"><span class="block text-3xl font-extrabold">[16]</span><span class="text-sm text-muted">[mese]</span></p><div><p class="font-bold">[Adempimento]</p><p class="text-sm text-stone-text">[Chi riguarda]</p></div><span class="pill bg-honey-100 text-honey-800">[Tutti / Forfettari]</span></li>
    <li class="grid gap-4 rounded-2xl border border-line bg-white p-5 sm:grid-cols-[90px_1fr_auto] sm:items-center"><p class="text-center"><span class="block text-3xl font-extrabold">[30]</span><span class="text-sm text-muted">[mese]</span></p><div><p class="font-bold">[Adempimento]</p><p class="text-sm text-stone-text">[Chi riguarda]</p></div><span class="pill bg-sand text-stone-text">[Ordinario]</span></li>
  </ol>
  <p class="mt-4 text-sm text-muted">Verifica sempre con il tuo commercialista. Fonte: [Agenzia delle Entrate].</p>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-3xl space-y-4 px-6 py-12">
  <div class="flex gap-4 rounded-xl border border-line bg-sand p-5" role="note"><span class="font-bold" aria-hidden="true">i</span><p><strong>Nota.</strong> [Informazione utile in più.]</p></div>
  <div class="flex gap-4 rounded-xl border border-honey-300 bg-honey-50 p-5" role="note"><span class="font-bold text-honey-700" aria-hidden="true">★</span><p><strong>Consiglio.</strong> [Un modo per fare prima.]</p></div>
  <div class="flex gap-4 rounded-xl border border-honey-600 bg-honey-100 p-5" role="note"><span class="font-bold text-honey-800" aria-hidden="true">!</span><p><strong>Attenzione.</strong> [Scadenza o errore frequente.]</p></div>
  <div class="flex gap-4 rounded-xl border border-err-fg/30 bg-err-bg p-5" role="alert"><span class="font-bold text-err-fg" aria-hidden="true">×</span><p class="text-err-fg"><strong>Da evitare.</strong> [Cosa può causare uno scarto o una sanzione.]</p></div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="px-6 py-20">
  <div class="mx-auto max-w-5xl rounded-[28px] bg-ink p-8 text-paper md:p-14">
    <h2 class="text-3xl font-bold md:text-4xl">Le scadenze fiscali, prima che arrivino</h2>
    <p class="mt-3 max-w-xl text-muted-dark">Un promemoria al mese con le scadenze per partite IVA e le novità sulla fatturazione elettronica.</p>
    <form action="[ACTION NEWSLETTER]" method="post" class="mt-8 flex max-w-lg flex-wrap gap-3" data-form>
      <label for="cnd-email" class="sr-only">La tua email</label>
      <input id="cnd-email" name="email" type="email" autocomplete="email" required placeholder="nome@esempio.it" class="min-h-12 min-w-0 flex-1 rounded-full border border-ink-700 bg-ink-800 px-5 text-base text-paper placeholder:text-muted-dark">
      <button type="submit" class="btn-primary">Iscrivimi</button>
      <p hidden tabindex="-1" class="w-full rounded-xl bg-ok-bg px-4 py-3 text-sm font-semibold text-ok-fg" data-form-ok>Fatto! Controlla la tua email.</p>
    </form>
  </div>
</section>
<!-- /wp:html -->
