<?php
/**
 * Title: Cta sticky bar
 * Slug: feesbee/cta-sticky-bar
 * Categories: feesbee-cta
 * Description: Barra fissa in fondo allo schermo, chiudibile. Per landing e articoli lunghi (una per pagina).
 * Keywords: feesbee, cta, sticky, bar
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<div class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white/95 px-4 py-3 shadow-[0_-10px_30px_rgba(31,29,26,0.08)] backdrop-blur" data-sticky-cta>
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
    <p class="text-sm font-semibold md:text-base">Prova Feesbee gratis per 30 giorni <span class="hidden font-normal text-muted sm:inline">· da 4,99 € al mese</span></p>
    <div class="flex items-center gap-2">
      <a href="https://app.feesbee.com/register" class="btn-primary min-h-11 px-5">Inizia ora</a>
      <button type="button" class="flex size-11 items-center justify-center rounded-full hover:bg-sand" aria-label="Chiudi la barra" data-sticky-close><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    </div>
  </div>
</div>
<!-- /wp:html -->
