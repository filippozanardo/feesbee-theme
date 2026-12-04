<?php
/**
 * Title: Pagina — Prenota una demo
 * Slug: feesbee/pagina-demo
 * Categories: feesbee-pagine
 * Description: Pagina completa: form-demo, trust-strip, testimonial-single.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto grid max-w-7xl gap-12 px-6 py-16 lg:grid-cols-2">
  <div>
    <h2 class="text-4xl font-bold md:text-5xl">Ti mostriamo Feesbee in 20 minuti</h2>
    <p class="mt-5 text-lg text-stone-text">Una videochiamata con chi sviluppa Feesbee: guardiamo insieme il tuo caso e rispondiamo alle domande.</p>
    <ul class="mt-8 space-y-3">
      <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Gratuita e senza impegno</li>
      <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Sul tuo regime e i tuoi documenti</li>
      <li class="flex gap-3"><svg class="mt-1 size-5 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Valutiamo anche la migrazione dei dati</li>
    </ul>
  </div>
  <form action="[ACTION DEMO]" method="post" class="card grid gap-5 p-6 md:p-8" data-form>
    <div class="grid gap-5 sm:grid-cols-2">
      <div><label for="fd-nome" class="block text-sm font-semibold">Nome</label><input id="fd-nome" name="nome" autocomplete="name" required class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base"></div>
      <div><label for="fd-email" class="block text-sm font-semibold">Email</label><input id="fd-email" name="email" type="email" autocomplete="email" required class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base"></div>
    </div>
    <div><label for="fd-tipo" class="block text-sm font-semibold">La tua attività</label><select id="fd-tipo" name="tipo" class="mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base"><option>Forfettario</option><option>Professionista in ordinario</option><option>PMI o startup</option><option>Operatore sanitario</option><option>Studio commercialista</option></select></div>
    <fieldset><legend class="text-sm font-semibold">Quando preferisci?</legend>
      <div class="mt-2 grid grid-cols-3 gap-2">
        <label class="flex min-h-12 cursor-pointer items-center justify-center rounded-xl border border-line text-sm font-semibold has-checked:border-ink has-checked:bg-honey-50"><input type="radio" name="quando" value="mattina" class="sr-only" checked>Mattina</label>
        <label class="flex min-h-12 cursor-pointer items-center justify-center rounded-xl border border-line text-sm font-semibold has-checked:border-ink has-checked:bg-honey-50"><input type="radio" name="quando" value="pomeriggio" class="sr-only">Pomeriggio</label>
        <label class="flex min-h-12 cursor-pointer items-center justify-center rounded-xl border border-line text-sm font-semibold has-checked:border-ink has-checked:bg-honey-50"><input type="radio" name="quando" value="sera" class="sr-only">Dopo le 18</label>
      </div>
    </fieldset>
    <label class="flex items-start gap-3 text-sm leading-relaxed"><input type="checkbox" name="consenso" required class="mt-0.5 size-5 accent-[#1F1D1A]"> <span>Ho letto e accetto la <a href="[/privacy-policy]" class="font-semibold underline">Privacy Policy</a>.</span></label>
    <button type="submit" class="btn-dark justify-self-start">Prenota la demo</button>
    <p hidden tabindex="-1" class="rounded-xl bg-ok-bg px-4 py-3 font-semibold text-ok-fg" data-form-ok>Grazie! Ti scriviamo per fissare l'orario.</p>
  </form>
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
<section class="mx-auto max-w-5xl px-6 py-24 text-center">
  <figure>
    <blockquote class="text-3xl leading-snug font-bold md:text-4xl">“[Una frase vera di un cliente che racconta un risultato concreto.]”</blockquote>
    <figcaption class="mt-8 flex items-center justify-center gap-4">
      <span class="flex size-14 items-center justify-center rounded-full bg-sand text-xs text-muted">[foto]</span>
      <span class="text-left"><span class="block font-semibold">[Nome Cognome]</span><span class="text-muted">[Professione, città]</span></span>
    </figcaption>
  </figure>
</section>
<!-- /wp:html -->
