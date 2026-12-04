<?php
/**
 * Title: Pagina — Calcolatore tasse forfettario
 * Slug: feesbee/pagina-calcolatore
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-minimal, calculator-forfettario, prose-article, cta-band.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 pt-10 pb-12 md:pt-14">
  <nav aria-label="Percorso" class="text-sm text-muted"><ol class="flex flex-wrap gap-2"><li><a href="/" class="hover:text-ink">Home</a></li><li aria-hidden="true">/</li><li aria-current="page" class="text-ink">Strumenti</li></ol></nav>
  <h1 class="mt-10 max-w-4xl text-4xl leading-[1.04] font-extrabold md:text-6xl">Quante tasse paga un forfettario? Calcolale in un minuto</h1>
  <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-text md:text-xl">Inserisci i ricavi e ottieni una stima di imposta, contributi e netto.</p>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-16">
  <div class="grid gap-8 lg:grid-cols-[1fr_1fr]" data-calc>
    <form class="card grid gap-5 p-6 md:p-8" onsubmit="return false">
      <h2 class="text-2xl font-bold">I tuoi dati</h2>
      <div><label for="c-ricavi" class="block text-sm font-semibold">Ricavi incassati nell'anno (€)</label><input id="c-ricavi" type="number" inputmode="decimal" min="0" step="100" value="30000" class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base" data-calc-ricavi></div>
      <div><label for="c-coeff" class="block text-sm font-semibold">Coefficiente di redditività (%)</label><input id="c-coeff" type="number" min="0" max="100" step="1" value="78" class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base" data-calc-coeff><p class="mt-1 text-sm text-muted">Dipende dal codice ATECO. [Link alla tabella ufficiale]</p></div>
      <fieldset><legend class="text-sm font-semibold">Imposta sostitutiva</legend>
        <div class="mt-2 flex gap-2">
          <label class="flex min-h-12 flex-1 cursor-pointer items-center justify-center rounded-xl border border-line has-checked:border-ink has-checked:bg-honey-50"><input type="radio" name="c-aliq" value="5" class="sr-only" data-calc-aliq> 5% (start-up)</label>
          <label class="flex min-h-12 flex-1 cursor-pointer items-center justify-center rounded-xl border border-line has-checked:border-ink has-checked:bg-honey-50"><input type="radio" name="c-aliq" value="15" checked class="sr-only" data-calc-aliq> 15%</label>
        </div>
      </fieldset>
      <div><label for="c-inps" class="block text-sm font-semibold">Aliquota contributi (%)</label><input id="c-inps" type="number" min="0" max="50" step="0.01" value="26.07" class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base" data-calc-inps><p class="mt-1 text-sm text-muted">[Verifica: gestione separata INPS dell'anno in corso. Artigiani e commercianti hanno regole diverse.]</p></div>
      <div><label for="c-versati" class="block text-sm font-semibold">Contributi versati nell'anno, deducibili (€)</label><input id="c-versati" type="number" min="0" step="100" value="0" class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base" data-calc-versati></div>
    </form>
    <div class="rounded-[24px] bg-ink p-6 text-paper md:p-8" aria-live="polite">
      <h2 class="text-2xl font-bold">Stima</h2>
      <dl class="mt-6 divide-y divide-ink-700">
        <div class="flex justify-between gap-4 py-3"><dt class="text-muted-dark">Reddito imponibile</dt><dd class="font-semibold whitespace-nowrap" data-calc-out="imponibile">—</dd></div>
        <div class="flex justify-between gap-4 py-3"><dt class="text-muted-dark">Imposta sostitutiva</dt><dd class="font-semibold whitespace-nowrap" data-calc-out="imposta">—</dd></div>
        <div class="flex justify-between gap-4 py-3"><dt class="text-muted-dark">Contributi</dt><dd class="font-semibold whitespace-nowrap" data-calc-out="contributi">—</dd></div>
      </dl>
      <div class="mt-6 rounded-2xl bg-ink-800 p-5"><p class="text-muted-dark">Ti resta, circa</p><p class="mt-1 text-5xl font-extrabold tracking-tightest text-honey-400" data-calc-out="netto">—</p><p class="mt-1 text-sm text-muted-dark" data-calc-out="mese">—</p></div>
      <p class="mt-6 text-sm text-muted-dark">Stima indicativa, non sostituisce il commercialista. Feesbee la aggiorna da sola con le tue fatture.</p>
      <a href="https://app.feesbee.com/register" class="btn-primary mt-6">Calcolala sulle tue fatture</a>
    </div>
  </div>
</section>
<!-- /wp:html -->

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
