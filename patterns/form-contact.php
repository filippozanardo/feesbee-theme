<?php
/**
 * Title: Form contact
 * Slug: feesbee/form-contact
 * Categories: feesbee-strumenti
 * Description: Modulo contatti con riquadri informativi accanto. Varia i campi per supporto/migrazione/early adopter.
 * Keywords: feesbee, form, contact
 * Viewport Width: 1280
 */
?>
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
