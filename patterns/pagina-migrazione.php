<?php
/**
 * Title: Pagina — Migrazione dati
 * Slug: feesbee/pagina-migrazione
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-minimal, steps, cta-split-dark, form-contact.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 pt-10 pb-12 md:pt-14">
  <nav aria-label="Percorso" class="text-sm text-muted"><ol class="flex flex-wrap gap-2"><li><a href="/" class="hover:text-ink">Home</a></li><li aria-hidden="true">/</li><li aria-current="page" class="text-ink">Migrazione dati</li></ol></nav>
  <h1 class="mt-10 max-w-4xl text-4xl leading-[1.04] font-extrabold md:text-6xl">Passa a Feesbee senza ricominciare da zero</h1>
  <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-text md:text-xl">Usi un altro gestionale? Trasferiamo noi clienti, fatture e catalogo.</p>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-24">
  <p class="eyebrow">Come funziona</p>
  <h2 class="mt-3 text-4xl font-bold md:text-5xl">Operativo in tre passi</h2>
  <ol class="mt-12 grid gap-6 md:grid-cols-3">
    <li class="relative card p-8"><span class="flex size-12 items-center justify-center rounded-full bg-honey-100 text-xl font-extrabold text-honey-800">1</span><h3 class="mt-6 text-xl font-bold">Crea l'account</h3><p class="mt-2 leading-relaxed text-stone-text">Ti registri in un minuto e scegli il tuo regime fiscale.</p></li>
    <li class="relative card p-8"><span class="flex size-12 items-center justify-center rounded-full bg-honey-100 text-xl font-extrabold text-honey-800">2</span><h3 class="mt-6 text-xl font-bold">Porta i tuoi dati</h3><p class="mt-2 leading-relaxed text-stone-text">Importi clienti e catalogo, o chiedi a noi la migrazione.</p></li>
    <li class="relative card p-8"><span class="flex size-12 items-center justify-center rounded-full bg-honey-100 text-xl font-extrabold text-honey-800">3</span><h3 class="mt-6 text-xl font-bold">Invia la prima fattura</h3><p class="mt-2 leading-relaxed text-stone-text">La compili, la controlli e la mandi allo SDI.</p></li>
  </ol>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="px-6 py-24">
  <div class="mx-auto grid max-w-7xl items-center gap-10 rounded-[28px] bg-ink p-8 text-paper md:p-14 lg:grid-cols-2">
    <div>
      <h2 class="text-3xl leading-[1.05] font-extrabold md:text-5xl">Passa a Feesbee <mark class="hl hl-dark">in un pomeriggio</mark>.</h2>
      <p class="mt-4 text-lg text-muted-dark">Ti portiamo noi clienti, fatture e catalogo dal vecchio software.</p>
    </div>
    <div class="rounded-2xl bg-ink-800 p-6">
      <ul class="space-y-3">
        <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Migrazione fatta a mano dal nostro team</li>
        <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Storico delle fatture consultabile</li>
        <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Da 4,99 € al mese dopo la prova</li>
      </ul>
      <div class="mt-6 flex flex-wrap gap-3"><a href="https://app.feesbee.com/register" class="btn-primary">Prova gratis</a><a href="/migrazione-dati/" class="btn border-[1.5px] border-ink-700 text-paper hover:border-paper">Richiedi la migrazione</a></div>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto grid max-w-7xl gap-12 px-6 py-16 lg:grid-cols-2">
  <div>
    <h2 class="text-4xl font-bold md:text-5xl">Scrivici</h2>
    <p class="mt-5 text-lg text-stone-text">Rispondiamo il prima possibile, di solito in giornata.</p>
    <dl class="mt-8 grid gap-4">
      <div class="card p-6"><dt class="text-sm font-semibold text-muted">Email</dt><dd class="mt-1 text-xl font-bold"><a href="mailto:info@feesbee.com" class="underline underline-offset-4">info@feesbee.com</a></dd></div>
      <div class="card p-6"><dt class="text-sm font-semibold text-muted">Società</dt><dd class="mt-1 font-semibold">Bee Bee s.r.l. · P.IVA 11800570969</dd><dd class="text-stone-text">[Indirizzo della sede]</dd></div>
    </dl>
  </div>
  <form action="[ACTION CONTATTI]" method="post" class="card grid gap-5 p-6 md:p-8" data-form>
    <div class="grid gap-5 sm:grid-cols-2">
      <div><label for="fc-nome" class="block text-sm font-semibold">Nome</label><input id="fc-nome" name="nome" autocomplete="name" required class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base"></div>
      <div><label for="fc-email" class="block text-sm font-semibold">Email</label><input id="fc-email" name="email" type="email" autocomplete="email" required class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base"></div>
    </div>
    <div><label for="fc-tel" class="block text-sm font-semibold">Telefono <span class="font-normal text-muted">(facoltativo)</span></label><input id="fc-tel" name="telefono" type="tel" autocomplete="tel" class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base"></div>
    <div><label for="fc-arg" class="block text-sm font-semibold">Argomento</label><select id="fc-arg" name="argomento" class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base"><option>Informazioni su Feesbee</option><option>Supporto sull'uso della piattaforma</option><option>Migrazione dati</option><option>Apertura partita IVA</option><option>Altro</option></select></div>
    <div><label for="fc-msg" class="block text-sm font-semibold">Messaggio</label><textarea id="fc-msg" name="messaggio" rows="5" required class="mt-2 w-full rounded-xl border border-line bg-white px-4 py-3 text-base"></textarea></div>
    <label class="flex items-start gap-3 text-sm leading-relaxed"><input type="checkbox" name="consenso" required class="mt-0.5 size-5 accent-[#1F1D1A]"> <span>Ho letto e accetto la <a href="[/privacy-policy]" class="font-semibold underline">Privacy Policy</a>.</span></label>
    <button type="submit" class="btn-dark justify-self-start">Invia il messaggio</button>
    <p hidden tabindex="-1" class="rounded-xl bg-ok-bg px-4 py-3 font-semibold text-ok-fg" data-form-ok>Grazie, abbiamo ricevuto il tuo messaggio.</p>
  </form>
</section>
<!-- /wp:html -->
