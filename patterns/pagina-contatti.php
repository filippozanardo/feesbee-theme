<?php
/**
 * Title: Pagina — Contatti
 * Slug: feesbee/pagina-contatti
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-minimal, form-contact, faq.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 pt-10 pb-12 md:pt-14">
  <nav aria-label="Percorso" class="text-sm text-muted"><ol class="flex flex-wrap gap-2"><li><a href="/" class="hover:text-ink">Home</a></li><li aria-hidden="true">/</li><li aria-current="page" class="text-ink">Contatti</li></ol></nav>
  <h1 class="mt-10 max-w-4xl text-4xl leading-[1.04] font-extrabold md:text-6xl">Contattaci</h1>
  <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-text md:text-xl">Vuoi informazioni o hai bisogno di aiuto? Ti rispondiamo il prima possibile.</p>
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
