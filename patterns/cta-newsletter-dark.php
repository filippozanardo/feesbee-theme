<?php
/**
 * Title: Cta newsletter dark
 * Slug: feesbee/cta-newsletter-dark
 * Categories: feesbee-cta
 * Description: Iscrizione newsletter su fondo scuro con promessa chiara.
 * Keywords: feesbee, cta, newsletter, dark
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="px-6 py-20">
  <div class="mx-auto max-w-5xl rounded-[28px] bg-ink p-8 text-paper md:p-14">
    <h2 class="text-3xl font-bold md:text-4xl">Le scadenze fiscali, prima che arrivino</h2>
    <p class="mt-3 max-w-xl text-muted-dark">Un promemoria al mese con le scadenze per partite IVA e le novità sulla fatturazione elettronica.</p>
    <form action="[ACTION NEWSLETTER]" method="post" class="mt-8 flex max-w-lg flex-wrap gap-3" data-form>
      <label for="cnd-email" class="sr-only">La tua email</label>
      <input id="cnd-email" name="email" type="email" autocomplete="email" required placeholder="nome@esempio.it" class="min-h-12 min-w-0 flex-1 rounded-full border border-ink-700 bg-ink-800 px-5 text-base text-paper placeholder:text-muted-dark">
      <button type="submit" class="btn-primary">Iscrivimi</button>
      <p hidden tabindex="-1" class="w-full rounded-xl bg-ok-bg px-4 py-3 text-sm font-semibold text-ok-fg" data-form-ok>Fatto! Controlla la tua email.</p>
    </form>
  </div>
</section>
<!-- /wp:html -->
