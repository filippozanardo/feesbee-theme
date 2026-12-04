<?php
/**
 * Title: Cookie banner
 * Slug: feesbee/cookie-banner
 * Categories: feesbee-struttura
 * Description: Interfaccia del banner cookie (solo grafica: collegala al tuo sistema di consenso). Rifiuta ha lo stesso peso di Accetta.
 * Keywords: feesbee, cookie, banner
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<div class="fixed inset-x-4 bottom-4 z-50 mx-auto max-w-3xl rounded-2xl border border-line bg-white p-5 shadow-[0_20px_60px_rgba(31,29,26,0.2)] md:p-6" role="dialog" aria-labelledby="cb-title" data-dismissible="fb-cookie">
  <p id="cb-title" class="font-bold">Cookie</p>
  <p class="mt-1 text-sm text-stone-text">Usiamo cookie tecnici e, con il tuo consenso, cookie di misurazione. <a href="[/cookie-policy]" class="font-semibold text-ink underline">Cookie Policy</a></p>
  <div class="mt-4 flex flex-wrap gap-2">
    <button type="button" class="btn-outline min-h-11 flex-1" data-dismiss>Rifiuta</button>
    <button type="button" class="btn-outline min-h-11 flex-1" data-dismiss>Personalizza</button>
    <button type="button" class="btn-dark min-h-11 flex-1" data-dismiss>Accetta</button>
  </div>
</div>
<!-- /wp:html -->
