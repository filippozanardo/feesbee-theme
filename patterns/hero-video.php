<?php
/**
 * Title: Hero video
 * Slug: feesbee/hero-video
 * Categories: feesbee-hero
 * Description: Hero centrato con video demo in loop e pulsante "Guarda la demo" (apre il dialog con audio). Per la home.
 * Keywords: feesbee, hero, video
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 pt-16 text-center md:pt-24">
  <p class="inline-flex rounded-full bg-honey-100 px-3.5 py-1.5 text-sm font-semibold text-honey-800">Per forfettari, professionisti e PMI</p>
  <h1 class="mx-auto mt-6 max-w-4xl text-5xl leading-[1.02] font-extrabold md:text-7xl">Fatture elettroniche giuste al <mark class="hl">primo invio</mark>.</h1>
  <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-stone-text md:text-xl">Crei la fattura, Feesbee la controlla e la invia allo SDI, poi ti dice com'è andata. Clienti, documenti e imposte in un unico pannello.</p>
  <div class="mt-8 flex flex-wrap justify-center gap-3">
    <a href="https://app.feesbee.com/register" class="btn-primary h-14 px-7 text-[17px]">Prova gratis 30 giorni</a>
    <button type="button" class="btn-outline h-14 px-7 text-[17px]" data-video-open>
      <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l10.5-6.5z"/></svg>
      Guarda la demo
    </button>
  </div>
  <ul class="mt-5 flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm text-muted">
    <li>✓ 30 giorni gratis</li><li>✓ Nessuna carta richiesta</li><li>✓ Importiamo i tuoi dati</li>
  </ul>
  <div class="mx-auto mt-12 mb-24 max-w-6xl overflow-hidden rounded-[22px] border border-line bg-white text-left shadow-[0_40px_100px_rgba(31,29,26,0.14)]">
    <div class="flex items-center gap-2 border-b border-line bg-sand px-4 py-3" aria-hidden="true">
      <span class="size-3 rounded-full bg-line"></span><span class="size-3 rounded-full bg-line"></span><span class="size-3 rounded-full bg-line"></span>
      <span class="ml-3 rounded-md bg-white px-3 py-1 text-xs text-muted">app.feesbee.com</span>
    </div>
    <div class="relative aspect-[16/9] bg-sand-2">
      <div class="absolute inset-0 flex items-center justify-center p-8 text-center text-muted">[Fallback se il video non carica: screenshot o mockup HTML del pannello]</div>
      <video class="absolute inset-0 size-full object-cover" autoplay muted loop playsinline preload="metadata" poster="https://feesbee.com/wp-content/uploads/2026/04/hero-image.png" data-hero-video>
        <source src="https://feesbee.com/wp-content/uploads/2026/03/demo.mp4" type="video/mp4">
      </video>
      <button type="button" class="absolute right-4 bottom-4 flex min-h-11 items-center gap-2 rounded-full bg-ink/90 px-4 text-sm font-semibold text-white hover:bg-ink" data-video-open>
        <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l10.5-6.5z"/></svg>
        Guarda con audio
      </button>
    </div>
  </div>
</section>
<!-- Dialog del video: una sola volta per pagina, serve a tutti i pulsanti [data-video-open] -->
<dialog class="m-auto w-[min(1100px,calc(100vw-32px))] rounded-2xl bg-ink p-0 backdrop:bg-ink/80" data-video-dialog aria-label="Demo di Feesbee">
  <div class="flex justify-end p-2"><button type="button" class="flex size-11 items-center justify-center rounded-full text-white hover:bg-ink-700" aria-label="Chiudi la demo" data-video-close>
    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button></div>
  <video class="aspect-video w-full" controls preload="none" poster="https://feesbee.com/wp-content/uploads/2026/04/hero-image.png" data-modal-video>
    <source src="https://feesbee.com/wp-content/uploads/2026/03/demo.mp4" type="video/mp4">
  </video>
</dialog>
<!-- /wp:html -->
