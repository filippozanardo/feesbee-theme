<?php
/**
 * Title: Hero form
 * Slug: feesbee/hero-form
 * Categories: feesbee-hero
 * Description: Hero con modulo di registrazione a destra. Per landing di campagna (Google/Meta Ads).
 * Keywords: feesbee, hero, form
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
