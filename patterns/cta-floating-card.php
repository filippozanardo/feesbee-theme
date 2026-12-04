<?php
/**
 * Title: Cta floating card
 * Slug: feesbee/cta-floating-card
 * Categories: feesbee-cta
 * Description: Piccola scheda fissa in basso a destra, chiudibile. Meno invadente della barra.
 * Keywords: feesbee, cta, floating, card
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<aside class="fixed right-4 bottom-4 z-40 w-[min(340px,calc(100vw-32px))] rounded-2xl border border-line bg-white p-5 shadow-[0_20px_50px_rgba(31,29,26,0.15)]" data-dismissible="fb-float">
  <button type="button" class="absolute top-2 right-2 flex size-10 items-center justify-center rounded-full hover:bg-sand" aria-label="Chiudi" data-dismiss><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
  <p class="pr-8 font-bold">Ti serve una mano a scegliere?</p>
  <p class="mt-1 text-sm text-stone-text">Prenota 20 minuti con chi sviluppa Feesbee.</p>
  <a href="/demo/" class="btn-dark mt-4 min-h-11 w-full">Prenota una demo</a>
</aside>
<!-- /wp:html -->
