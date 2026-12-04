<?php
/**
 * Title: Cta email
 * Slug: feesbee/cta-email
 * Categories: feesbee-cta
 * Description: Iscrizione con sola email (newsletter o aggiornamenti). Per guide, changelog, fine articolo.
 * Keywords: feesbee, cta, email
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="px-6 py-20">
  <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-8 rounded-2xl border border-line bg-white p-8 md:p-10">
    <div class="max-w-md"><h2 class="text-2xl font-bold md:text-3xl">Guide e novità, una volta al mese</h2><p class="mt-2 text-stone-text">Scadenze fiscali, novità di Feesbee e guide pratiche. Niente spam.</p></div>
    <form action="[ACTION NEWSLETTER]" method="post" class="flex w-full max-w-md flex-wrap gap-3" data-form>
      <label for="ce-email" class="sr-only">La tua email</label>
      <input id="ce-email" name="email" type="email" autocomplete="email" required placeholder="nome@esempio.it" class="min-h-12 min-w-0 flex-1 rounded-full border border-line bg-paper px-5 text-base">
      <button type="submit" class="btn-dark">Iscriviti</button>
      <p hidden tabindex="-1" class="w-full rounded-xl bg-ok-bg px-4 py-3 text-sm font-semibold text-ok-fg" data-form-ok>Fatto! Controlla la tua email per confermare.</p>
    </form>
  </div>
</section>
<!-- /wp:html -->
