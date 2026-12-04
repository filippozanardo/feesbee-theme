<?php
/**
 * Title: Lead magnet
 * Slug: feesbee/lead-magnet
 * Categories: feesbee-contenuti
 * Description: Risorsa scaricabile in cambio dell'email (guida PDF, checklist).
 * Keywords: feesbee, lead, magnet
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="px-6 py-24">
  <div class="mx-auto grid max-w-6xl items-center gap-10 rounded-[28px] bg-honey-100 p-8 md:p-14 lg:grid-cols-[1fr_1.2fr]">
    <div class="mx-auto flex aspect-[3/4] w-56 items-center justify-center rounded-lg bg-white p-6 text-center text-muted shadow-[0_20px_50px_rgba(31,29,26,0.15)]">[Copertina della guida]</div>
    <div>
      <p class="eyebrow">Guida gratuita · PDF</p>
      <h2 class="mt-3 text-3xl font-bold md:text-4xl">[La guida completa al regime forfettario]</h2>
      <ul class="mt-5 space-y-2 text-stone-text"><li>✓ [Cosa impari]</li><li>✓ [Cosa impari]</li><li>✓ [Cosa impari]</li></ul>
      <form action="[ACTION LEAD]" method="post" class="mt-6 flex flex-wrap gap-3" data-form>
        <label for="lm-email" class="sr-only">La tua email</label>
        <input id="lm-email" name="email" type="email" autocomplete="email" required placeholder="nome@esempio.it" class="min-h-12 min-w-0 flex-1 rounded-full border border-line bg-white px-5 text-base">
        <button type="submit" class="btn-dark">Scarica gratis</button>
        <p hidden tabindex="-1" class="w-full rounded-xl bg-ok-bg px-4 py-3 text-sm font-semibold text-ok-fg" data-form-ok>Ti abbiamo inviato la guida via email.</p>
      </form>
    </div>
  </div>
</section>
<!-- /wp:html -->
