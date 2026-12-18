<?php
/**
 * Title: Pagina — Commercialisti (area Studio)
 * Slug: feesbee/pagina-commercialisti
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-minimal, come funziona l'area Studio, values, form-contact.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 pt-10 pb-12 md:pt-14">
  <nav aria-label="Percorso" class="text-sm text-muted"><ol class="flex flex-wrap gap-2"><li><a href="/" class="hover:text-ink">Home</a></li><li aria-hidden="true">/</li><li aria-current="page" class="text-ink">Commercialisti</li></ol></nav>
  <h1 class="mt-10 max-w-4xl text-4xl leading-[1.04] font-extrabold md:text-6xl">Le fatture di tutti i tuoi clienti, in un'unica area</h1>
  <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-text md:text-xl">Il tuo cliente ti invita, tu accedi gratis a fatture e documenti di tutti i tuoi clienti nell'area Studio.</p>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="bg-honey-50 px-6 py-24">
  <div class="mx-auto max-w-7xl">
    <p class="inline-flex rounded-full bg-ink px-3.5 py-1.5 text-sm font-semibold text-paper">Area Studio · gratis</p>
    <h2 class="mt-5 max-w-3xl text-4xl font-bold md:text-5xl">Il cliente ti invita, tu vedi tutto.</h2>
    <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <div class="card p-6"><span class="pill bg-honey-100 text-honey-800">Incluso</span><h3 class="mt-4 font-bold">Dashboard multi-cliente</h3><p class="mt-2 text-sm text-stone-text">Scadenze, pagamenti scaduti e problemi SdI di tutti i clienti.</p></div>
      <div class="card p-6"><span class="pill bg-honey-100 text-honey-800">Incluso</span><h3 class="mt-4 font-bold">Fatture emesse e ricevute</h3><p class="mt-2 text-sm text-stone-text">Con lo stato dello SdI, per ogni cliente.</p></div>
      <div class="card p-6"><span class="pill bg-honey-100 text-honey-800">Incluso</span><h3 class="mt-4 font-bold">XML, PDF e allegati</h3><p class="mt-2 text-sm text-stone-text">Scarichi i file originali, senza chiederli.</p></div>
      <div class="card p-6"><span class="pill bg-honey-100 text-honey-800">Incluso</span><h3 class="mt-4 font-bold">Collaboratori</h3><p class="mt-2 text-sm text-stone-text">Colleghi dello studio con ruolo Editor o Viewer.</p></div>
    </div>
    <a href="#partecipa" class="btn-dark mt-10">Hai domande? Scrivici</a>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="bg-sand px-6 py-24">
  <div class="mx-auto max-w-7xl">
    <h2 class="text-4xl font-bold md:text-5xl">In cosa crediamo</h2>
    <div class="mt-10 grid gap-4 md:grid-cols-3">
      <div class="card p-8"><h3 class="text-xl font-bold">Semplice prima di tutto</h3><p class="mt-2 text-stone-text">[Se una funzione richiede un manuale, va rifatta.]</p></div>
      <div class="card p-8"><h3 class="text-xl font-bold">Prezzi chiari</h3><p class="mt-2 text-stone-text">[Nessun costo nascosto, nessun vincolo.]</p></div>
      <div class="card p-8"><h3 class="text-xl font-bold">Persone vere</h3><p class="mt-2 text-stone-text">[All'assistenza risponde chi costruisce il prodotto.]</p></div>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section id="partecipa" class="mx-auto grid max-w-7xl scroll-mt-28 gap-12 px-6 py-16 lg:grid-cols-2">
  <div>
    <h2 class="text-4xl font-bold md:text-5xl">Domande sull'area Studio?</h2>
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
