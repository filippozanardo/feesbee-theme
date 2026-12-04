<?php
/**
 * Title: Pagina — Landing di campagna
 * Slug: feesbee/pagina-landing
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-form, trust-strip, features-tabs, stats, reviews, pricing-single, faq, cta-band, cta-sticky-bar.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="bg-ink px-6 py-16 text-paper md:py-24">
  <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[1.1fr_1fr]">
    <div>
      <p class="inline-flex rounded-full bg-honey-500 px-3.5 py-1.5 text-sm font-semibold text-on-honey">[Offerta della campagna: es. 30 giorni gratis]</p>
      <h1 class="mt-6 text-4xl leading-[1.03] font-extrabold md:text-6xl">Il software di fatturazione elettronica per forfettari da <mark class="hl hl-dark">4,99 € al mese</mark>.</h1>
      <p class="mt-6 max-w-xl text-lg leading-relaxed text-muted-dark">Fatture allo SDI, fatture dei fornitori e previsione delle tasse. Senza installare niente, senza firma digitale.</p>
      <ul class="mt-8 space-y-3 text-[17px]">
        <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Diciture e bollo del forfettario già impostati</li>
        <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Sai in anticipo quante tasse pagherai</li>
        <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Ti portiamo noi i dati dal vecchio software</li>
      </ul>
    </div>
    <form data-brut action="https://app.feesbee.com/register" method="get" class="rounded-2xl bg-paper p-6 text-ink md:p-8">
      <h2 class="text-2xl font-bold">Inizia la prova gratuita</h2>
      <p class="mt-1 text-stone-text">30 giorni, nessuna carta richiesta.</p>
      <div class="mt-6 grid gap-4">
        <div><label for="hf-nome" class="block text-sm font-semibold">Nome</label><input id="hf-nome" name="name" autocomplete="name" required class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base"></div>
        <div><label for="hf-email" class="block text-sm font-semibold">Email</label><input id="hf-email" name="email" type="email" autocomplete="email" required class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base"></div>
        <div><label for="hf-regime" class="block text-sm font-semibold">Regime fiscale</label><select id="hf-regime" name="regime" class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base"><option>Forfettario</option><option>Ordinario</option><option>Società</option></select></div>
        <button type="submit" class="btn-primary h-14 text-[17px]">Crea l'account gratis</button>
        <p class="text-center text-xs text-muted">Registrandoti accetti i <a href="[/termini]" class="underline">Termini</a> e la <a href="[/privacy-policy]" class="underline">Privacy Policy</a>.</p>
      </div>
    </form>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="border-y border-line bg-white px-6 py-6">
  <ul class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-10 gap-y-3 text-sm font-semibold text-stone-text">
    <li>Invio allo SDI tramite intermediario accreditato</li>
    <li>Pagamenti sicuri con Stripe</li>
    <li>Nessuna installazione</li>
    <li>Assistenza in italiano</li>
    <li>[Dati su server in UE: verifica]</li>
  </ul>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="bg-ink px-6 py-24 text-paper">
  <div class="mx-auto max-w-7xl">
    <h2 class="max-w-3xl text-4xl leading-[1.05] font-bold md:text-5xl">Dalla bozza alla consegna, in <mark class="hl hl-dark">quattro passi</mark>.</h2>
    <div class="mt-10 flex flex-wrap gap-2" role="tablist" aria-label="Come funziona">
      <button type="button" role="tab" id="ft-tab-1" aria-controls="ft-panel-1" aria-selected="true" class="min-h-12 rounded-full border border-ink-700 px-5 font-semibold aria-selected:border-honey-500 aria-selected:bg-honey-500 aria-selected:text-on-honey" data-tab>1 · Crea</button>
      <button type="button" role="tab" id="ft-tab-2" aria-controls="ft-panel-2" aria-selected="false" tabindex="-1" class="min-h-12 rounded-full border border-ink-700 px-5 font-semibold aria-selected:border-honey-500 aria-selected:bg-honey-500 aria-selected:text-on-honey" data-tab>2 · Controlla</button>
      <button type="button" role="tab" id="ft-tab-3" aria-controls="ft-panel-3" aria-selected="false" tabindex="-1" class="min-h-12 rounded-full border border-ink-700 px-5 font-semibold aria-selected:border-honey-500 aria-selected:bg-honey-500 aria-selected:text-on-honey" data-tab>3 · Invia</button>
    </div>
    <div id="ft-panel-1" role="tabpanel" aria-labelledby="ft-tab-1" class="mt-8 grid items-center gap-10 lg:grid-cols-2">
      <div><h3 class="text-3xl font-bold">Scrivi la fattura come una mail</h3><p class="mt-4 text-lg leading-relaxed text-muted-dark">Scegli il cliente, aggiungi le righe dal catalogo: IVA, bollo e totali si calcolano mentre scrivi.</p></div>
      <div class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-ink-800 p-8 text-center text-muted-dark">[Screenshot passo 1]</div>
    </div>
    <div id="ft-panel-2" role="tabpanel" aria-labelledby="ft-tab-2" hidden class="mt-8 grid items-center gap-10 lg:grid-cols-2">
      <div><h3 class="text-3xl font-bold">Controlla prima di inviare</h3><p class="mt-4 text-lg leading-relaxed text-muted-dark">Totali, IVA, bollo e dati del cliente sotto gli occhi prima dell'invio. [Controllo AI: quando è pronto]</p></div>
      <div class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-ink-800 p-8 text-center text-muted-dark">[Screenshot passo 2]</div>
    </div>
    <div id="ft-panel-3" role="tabpanel" aria-labelledby="ft-tab-3" hidden class="mt-8 grid items-center gap-10 lg:grid-cols-2">
      <div><h3 class="text-3xl font-bold">Un clic e va allo SDI</h3><p class="mt-4 text-lg leading-relaxed text-muted-dark">Feesbee invia la fattura e segue ogni notifica. Se viene scartata, ti spiega perché.</p></div>
      <div class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-ink-800 p-8 text-center text-muted-dark">[Screenshot passo 3]</div>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-20">
  <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="card p-7"><dt class="text-sm font-semibold text-muted">Fatture inviate al mese</dt><dd class="mt-2 text-5xl font-extrabold tracking-tightest">[0.000]</dd></div>
    <div class="card p-7"><dt class="text-sm font-semibold text-muted">Fatture ricevute al mese</dt><dd class="mt-2 text-5xl font-extrabold tracking-tightest">[0.000]</dd></div>
    <div class="card p-7"><dt class="text-sm font-semibold text-muted">Attività che usano Feesbee</dt><dd class="mt-2 text-5xl font-extrabold tracking-tightest">[000]</dd></div>
    <div class="rounded-2xl bg-ink p-7 text-paper"><dt class="text-sm font-semibold text-muted-dark">Prova gratuita</dt><dd class="mt-2 text-5xl font-extrabold tracking-tightest">30 giorni</dd></div>
  </dl>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="bg-sand px-6 py-24">
  <div class="mx-auto max-w-7xl">
    <div class="flex flex-wrap items-end justify-between gap-6">
      <h2 class="text-4xl font-bold md:text-5xl">Cosa dice chi usa Feesbee</h2>
      <a href="[LINK TRUSTPILOT]" class="font-semibold underline underline-offset-4">Tutte le recensioni su Trustpilot →</a>
    </div>
    <div class="mt-10 grid gap-4 md:grid-cols-3">
      <figure class="card flex flex-col p-7"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 flex-1 text-lg leading-relaxed">“[Testo della recensione reale]”</blockquote><figcaption class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione, città]</span></figcaption></figure>
      <figure class="card flex flex-col p-7"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 flex-1 text-lg leading-relaxed">“[Testo della recensione reale]”</blockquote><figcaption class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione, città]</span></figcaption></figure>
      <figure class="card flex flex-col p-7"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 flex-1 text-lg leading-relaxed">“[Testo della recensione reale]”</blockquote><figcaption class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione, città]</span></figcaption></figure>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="px-6 py-24">
  <div data-brut class="mx-auto grid max-w-5xl overflow-hidden rounded-[28px] border border-line bg-white md:grid-cols-2">
    <div class="p-8 md:p-12">
      <p class="eyebrow">[Offerta]</p>
      <h2 class="mt-3 text-3xl font-bold md:text-4xl">Basic per forfettari</h2>
      <p class="mt-4"><span class="text-6xl font-extrabold tracking-tightest">4,99 €</span> <span class="text-muted">/ mese + IVA</span></p>
      <p class="mt-2 text-stone-text">Oppure 53,99 € all'anno.</p>
      <a href="https://app.feesbee.com/register" class="btn-primary mt-8 h-14 px-8 text-[17px]">Prova gratis 30 giorni</a>
    </div>
    <div class="bg-sand p-8 md:p-12">
      <p class="font-bold">Incluso</p>
      <ul class="mt-4 space-y-3">
        <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>130 fatture</li>
        <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Preventivi, ordini, proforma, DDT</li>
        <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Clienti e fornitori</li>
        <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Report e simulazione imposte</li>
        <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Personalizzazione documenti</li>
      </ul>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto grid max-w-7xl gap-12 px-6 py-24 lg:grid-cols-[1fr_2fr]">
  <div>
    <h2 class="text-4xl font-bold md:text-5xl">Domande frequenti</h2>
    <p class="mt-4 text-stone-text">Non trovi la risposta? <a href="/contatti/" class="font-semibold text-ink underline">Scrivici</a>.</p>
  </div>
  <div class="divide-y divide-line border-y border-line">
    <details class="group py-5" open><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Quanto dura la prova gratuita?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">30 giorni, con accesso a tutti i servizi.</p></details>
    <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Dopo la prova sono vincolato?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">No. Se non rinnovi non puoi più usare i servizi, ma non perdi i documenti caricati.</p></details>
    <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Devo installare qualcosa?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">No, ti basta un browser su computer, tablet o smartphone.</p></details>
    <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Serve una firma digitale?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">No, basta l'iscrizione.</p></details>
  </div>
</section>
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

<!-- wp:html -->
<div class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white/95 px-4 py-3 shadow-[0_-10px_30px_rgba(31,29,26,0.08)] backdrop-blur" data-sticky-cta>
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
    <p class="text-sm font-semibold md:text-base">Prova Feesbee gratis per 30 giorni <span class="hidden font-normal text-muted sm:inline">· da 4,99 € al mese</span></p>
    <div class="flex items-center gap-2">
      <a href="https://app.feesbee.com/register" class="btn-primary min-h-11 px-5">Inizia ora</a>
      <button type="button" class="flex size-11 items-center justify-center rounded-full hover:bg-sand" aria-label="Chiudi la barra" data-sticky-close><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    </div>
  </div>
</div>
<!-- /wp:html -->
