<?php
/**
 * Title: Pagina — Home (stile Feesbee)
 * Slug: feesbee/pagina-home
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-invoice, how-it-works-path, features-alternating, sdi-error-codes, pricing-receipt, founder, faq, cta-stamp.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto grid max-w-7xl items-center gap-14 px-6 pt-14 pb-24 md:pt-20 lg:grid-cols-[1.05fr_1fr]">
  <div>
    <p class="inline-flex rounded-full bg-honey-100 px-3.5 py-1.5 text-sm font-semibold text-honey-800">Per forfettari, professionisti e PMI</p>
    <h1 class="mt-6 text-5xl leading-[1.02] font-extrabold md:text-7xl">Fatture elettroniche giuste al <mark class="hl">primo invio</mark>.</h1>
    <p class="mt-6 max-w-xl text-lg leading-relaxed text-stone-text md:text-xl">Feesbee le invia allo SDI e ti avvisa se qualcosa non va. Se una fattura torna indietro, sai perché e cosa correggere.</p>
    <div class="mt-8 flex flex-wrap items-center gap-3">
      <a href="https://app.feesbee.com/register" class="btn-primary h-14 px-7 text-[17px]">Prova gratis 30 giorni</a>
      <button type="button" class="btn-outline h-14 px-7 text-[17px]" data-video-open>Guarda la demo</button>
    </div>
    <p class="mt-5 text-sm text-muted">Da 4,99 € al mese · nessuna carta per la prova</p>
  </div>
  <div class="relative mx-auto w-full max-w-md py-6">
    <div class="absolute inset-0 translate-x-5 translate-y-4 rotate-3 rounded-md border border-line bg-white" aria-hidden="true"></div>
    <div data-brut class="relative -rotate-2 rounded-md border border-line bg-white p-8 font-mono text-[13px] text-stone-text shadow-[0_30px_60px_rgba(31,29,26,0.10)]">
      <div class="flex items-start justify-between"><svg class="h-10 w-auto fill-honey-500" viewBox="-2 -2 62 145" aria-hidden="true"><path d="M52,.29C46.13,8.71,6.58,65.66,3,71.72c-3.9,6.54-3.83,13.55-.55,22.07s26,46.89,27.89,46.81,14.47-36.68,17.94-45.42c3.57-9-1.25-19.49-3.3-23.07a.83.83,0,0,0-1.44,0C40.42,77.55,28.75,98.23,27.35,100s-5-5.16-5.81-7.47C19.6,86.85,19.79,84.48,21,82.1c3-6,24.71-36.18,33-48.32C61.09,23.31,55,5.2,53.17.43A.68.68,0,0,0,52,.29Z"/></svg><div class="text-right"><p class="text-[15px] font-semibold text-ink">FATTURA 47/2026</p><p class="mt-1">03/12/2026</p></div></div>
      <p class="mt-8 leading-7">Cliente: [Cliente] Srl<br>P.IVA [00000000000]<br>Cod. destinatario <span class="code-chip">[KRRH6B9]</span></p>
      <dl class="mt-6 grid grid-cols-[1fr_auto] gap-y-2.5 border-t border-dashed border-line-strong pt-4">
        <dt>Consulenza novembre</dt><dd>800,00</dd>
        <dt>Bollo virtuale</dt><dd>2,00</dd>
        <dt class="font-semibold text-ink">Totale</dt><dd class="font-semibold text-ink">802,00 €</dd>
      </dl>
      <p class="mt-10 text-right"><span class="stamp font-sans text-xl">Consegnata<span class="block text-[11px] font-semibold tracking-wide normal-case">SDI · 03/12 · 10:42</span></span></p>
      <p class="mt-4 text-[11px] text-muted">Dati di esempio</p>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="bg-sand px-6 py-24">
  <div class="mx-auto max-w-7xl">
    <h2 class="max-w-3xl text-4xl leading-[1.05] font-bold md:text-5xl">Ogni fattura fa lo stesso viaggio. <mark class="hl">Lo seguiamo noi.</mark></h2>
    <div class="relative mt-14">
      <svg class="pointer-events-none absolute inset-x-0 top-0 hidden h-24 w-full text-ink md:block" viewBox="0 0 1150 160" preserveAspectRatio="none" aria-hidden="true"><path class="flight" d="M 40 60 C 200 -10, 300 140, 440 70 S 700 0, 820 80 S 1020 150, 1120 40" fill="none" stroke="currentColor" stroke-width="2.5" stroke-dasharray="2 12" stroke-linecap="round" vector-effect="non-scaling-stroke"/></svg>
      <ol class="relative grid gap-5 md:grid-cols-4 md:pt-24">
        <li class="card p-6"><p class="font-mono text-sm font-semibold text-honey-700">01 · scrivi</p><h3 class="mt-3 text-xl font-bold">Cliente, righe, fatto</h3><p class="mt-2 leading-relaxed text-stone-text">Dati dalla Camera di Commercio, prezzi dal tuo catalogo.</p></li>
        <li class="card p-6 md:mt-14"><p class="font-mono text-sm font-semibold text-honey-700">02 · controlla</p><h3 class="mt-3 text-xl font-bold">Bollo, IVA, ritenute</h3><p class="mt-2 leading-relaxed text-stone-text">Calcolati in base al tuo regime, il bollo aggiunto quando serve.</p></li>
        <li data-brut class="rounded-2xl bg-ink p-6 text-paper md:mt-3"><p class="font-mono text-sm font-semibold text-honey-400">03 · sdi</p><h3 class="mt-3 text-xl font-bold">Parte in un clic</h3><p class="mt-2 leading-relaxed text-muted-dark">Segui ogni notifica. Se viene scartata, ti spieghiamo il codice.</p></li>
        <li data-brut class="relative rounded-2xl bg-ok-bg p-6 md:mt-16"><p class="font-mono text-sm font-semibold text-ok-fg">04 · consegnata</p><h3 class="mt-3 text-xl font-bold">Ricevuta in archivio</h3><p class="mt-2 leading-relaxed text-ok-fg">La ricevuta di consegna resta salvata con la fattura.</p><svg class="absolute -top-14 right-2 h-10 w-auto rotate-[28deg] fill-honey-500" viewBox="-2 -2 62 145" aria-hidden="true"><path d="M52,.29C46.13,8.71,6.58,65.66,3,71.72c-3.9,6.54-3.83,13.55-.55,22.07s26,46.89,27.89,46.81,14.47-36.68,17.94-45.42c3.57-9-1.25-19.49-3.3-23.07a.83.83,0,0,0-1.44,0C40.42,77.55,28.75,98.23,27.35,100s-5-5.16-5.81-7.47C19.6,86.85,19.79,84.48,21,82.1c3-6,24.71-36.18,33-48.32C61.09,23.31,55,5.2,53.17.43A.68.68,0,0,0,52,.29Z"/></svg></li>
      </ol>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl space-y-24 px-6 py-24">
  <div class="grid items-center gap-12 lg:grid-cols-2">
    <div>
      <p class="eyebrow">Fatture passive</p>
      <h2 class="mt-3 text-3xl font-bold md:text-5xl">Le fatture dei fornitori arrivano da sole</h2>
      <p class="mt-5 text-lg leading-relaxed text-stone-text">Entrano in Feesbee in automatico: le apri, scarichi il PDF ministeriale e segni quando le hai pagate.</p>
      <a href="/funzionalita/fatture-passive/" class="mt-6 inline-block font-semibold underline underline-offset-4">Scopri le fatture passive →</a>
    </div>
    <div class="flex aspect-[4/3] items-center justify-center rounded-[22px] border border-line bg-sand p-8 text-center text-muted">[Screenshot fatture passive, 1200×900]</div>
  </div>
  <div class="grid items-center gap-12 lg:grid-cols-2">
    <div class="lg:order-2">
      <p class="eyebrow">Previsione imposte</p>
      <h2 class="mt-3 text-3xl font-bold md:text-5xl">Sai quanto pagherai prima che arrivi l'F24</h2>
      <p class="mt-5 text-lg leading-relaxed text-stone-text">Da fatture e costi Feesbee stima reddito, imposte e contributi, per forfettari, ordinari e società di capitali.</p>
      <a href="/funzionalita/previsione-imposte/" class="mt-6 inline-block font-semibold underline underline-offset-4">Scopri la previsione imposte →</a>
    </div>
    <div class="flex aspect-[4/3] items-center justify-center rounded-[22px] border border-line bg-sand p-8 text-center text-muted lg:order-1">[Screenshot previsione imposte, 1200×900]</div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-5xl px-6 py-24">
  <h2 class="text-4xl leading-[1.05] font-bold md:text-5xl">Fattura scartata? <mark class="hl">Ti diciamo perché.</mark></h2>
  <p class="mt-4 max-w-2xl text-lg text-stone-text">Lo SDI risponde con un codice. Feesbee lo traduce e ti indica cosa correggere. Alcuni dei più frequenti:</p>
  <ul class="mt-10 divide-y divide-line rounded-2xl border border-line bg-white">
    <li class="grid gap-3 p-5 sm:grid-cols-[110px_1fr] sm:items-baseline"><span class="code-chip justify-self-start text-base">00404</span><div><p class="font-bold">Fattura duplicata</p><p class="text-stone-text">[Spiegazione verificata e cosa fare.]</p></div></li>
    <li class="grid gap-3 p-5 sm:grid-cols-[110px_1fr] sm:items-baseline"><span class="code-chip justify-self-start text-base">00305</span><div><p class="font-bold">Partita IVA del cliente non valida</p><p class="text-stone-text">[Spiegazione verificata e cosa fare.]</p></div></li>
    <li class="grid gap-3 p-5 sm:grid-cols-[110px_1fr] sm:items-baseline"><span class="code-chip justify-self-start text-base">00311</span><div><p class="font-bold">Codice destinatario non valido</p><p class="text-stone-text">[Spiegazione verificata e cosa fare.]</p></div></li>
    <li class="grid gap-3 p-5 sm:grid-cols-[110px_1fr] sm:items-baseline"><span class="code-chip justify-self-start text-base">00400</span><div><p class="font-bold">Natura IVA mancante con aliquota zero</p><p class="text-stone-text">[Spiegazione verificata e cosa fare.]</p></div></li>
  </ul>
  <p class="mt-4 text-sm text-muted">Fonte: specifiche tecniche del Sistema di Interscambio. [Verifica codici e descrizioni prima di pubblicare.]</p>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto grid max-w-7xl items-center gap-14 px-6 py-24 lg:grid-cols-[1fr_440px]">
  <div>
    <h2 class="text-4xl leading-[1.05] font-bold md:text-5xl">Il conto, <mark class="hl">tutto qui</mark>.</h2>
    <p class="mt-5 max-w-lg text-lg leading-relaxed text-stone-text">Tre piani: cambia solo quante fatture fai. 30 giorni gratis, nessun vincolo, e se non rinnovi i tuoi documenti restano tuoi.</p>
    <a href="https://app.feesbee.com/register" class="btn-primary mt-8 h-14 px-7 text-[17px]">Prova gratis 30 giorni</a>
  </div>
  <div class="receipt rotate-1 text-[15px] text-ink">
    <p class="text-center font-semibold tracking-[0.12em]">FEESBEE · LISTINO</p>
    <p class="mt-1 mb-5 text-center text-xs text-muted">al mese, IVA esclusa</p>
    <dl class="grid grid-cols-[1fr_auto] gap-y-4 border-t border-dashed border-line-strong pt-4">
      <dt>BASIC<span class="block text-xs text-muted">130 fatture</span></dt><dd class="font-semibold">4,99</dd>
      <dt>PREMIUM<span class="block text-xs text-muted">260 fatture</span></dt><dd class="font-semibold">12,99</dd>
      <dt>ADVANCED<span class="block text-xs text-muted">800 fatture</span></dt><dd class="font-semibold">21,99</dd>
    </dl>
    <dl class="mt-4 grid grid-cols-[1fr_auto] gap-y-1.5 border-t border-dashed border-line-strong pt-3 text-[13px] text-stone-text">
      <dt>Prova gratuita</dt><dd>30 gg</dd>
      <dt>Firma digitale</dt><dd>non serve</dd>
      <dt>Migrazione dati</dt><dd>la facciamo noi</dd>
    </dl>
    <p class="mt-5 text-center text-xs text-muted">grazie e buon lavoro</p>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-24">
  <div class="grid items-center gap-12 rounded-[28px] border border-line bg-white p-8 md:p-14 lg:grid-cols-[320px_1fr]">
    <div class="flex aspect-square items-center justify-center rounded-2xl bg-sand text-center text-muted">[Foto, 640×640]</div>
    <div>
      <p class="eyebrow">Chi siamo</p>
      <h2 class="mt-3 text-3xl font-bold md:text-4xl">Dietro Feesbee ci sono persone vere.</h2>
      <p class="mt-5 text-lg leading-relaxed text-stone-text">[Due o tre frasi: chi sei, perché hai creato Feesbee, cosa ti sta a cuore. Se scrivi all'assistenza, rispondi tu.]</p>
      <p class="mt-6 font-semibold">[Nome Cognome] · <span class="font-normal text-muted">Fondatore, Bee Bee s.r.l.</span></p>
      <a href="/contatti/" class="btn-outline mt-6">Scrivici</a>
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
<section class="mx-auto max-w-4xl px-6 py-24 text-center">
  <p class="py-6"><span class="stamp stamp-ink text-3xl md:text-5xl">Pronta da inviare</span></p>
  <p class="mx-auto mt-10 max-w-xl text-lg text-stone-text">La tua prossima fattura. Prova Feesbee 30 giorni, senza carta.</p>
  <a href="https://app.feesbee.com/register" class="btn-primary mt-8 h-14 px-8 text-[17px]">Prova gratis 30 giorni</a>
</section>
<!-- /wp:html -->
