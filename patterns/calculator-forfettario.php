<?php
/**
 * Title: Calculator forfettario
 * Slug: feesbee/calculator-forfettario
 * Categories: feesbee-strumenti
 * Description: Calcolatore tasse per forfettari (lead magnet). I parametri sono campi modificabili: VERIFICA aliquote e contributi dell'anno prima di pubblicare.
 * Keywords: feesbee, calculator, forfettario
 * Viewport Width: 1280
 */
?>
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
