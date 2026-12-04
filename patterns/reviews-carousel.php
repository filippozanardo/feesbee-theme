<?php
/**
 * Title: Reviews carousel
 * Slug: feesbee/reviews-carousel
 * Categories: feesbee-fiducia
 * Description: Recensioni in un carosello scorrevole con frecce (anche da tastiera). Solo recensioni reali.
 * Keywords: feesbee, reviews, carousel
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="bg-sand px-6 py-24" data-carousel>
  <div class="mx-auto max-w-7xl">
    <div class="flex flex-wrap items-end justify-between gap-6">
      <h2 class="text-4xl font-bold md:text-5xl">Le parole di chi usa Feesbee</h2>
      <div class="flex gap-2">
        <button type="button" class="flex size-12 items-center justify-center rounded-full border border-line bg-white hover:border-ink" aria-label="Recensione precedente" data-carousel-prev><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg></button>
        <button type="button" class="flex size-12 items-center justify-center rounded-full border border-line bg-white hover:border-ink" aria-label="Recensione successiva" data-carousel-next><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></button>
      </div>
    </div>
    <ul class="mt-10 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-4 [scrollbar-width:thin]" tabindex="0" aria-label="Recensioni" data-carousel-track>
      <li class="card min-w-0 shrink-0 basis-[85%] snap-start p-7 sm:basis-[45%] lg:basis-[31%]"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 text-lg leading-relaxed">“[Recensione reale]”</blockquote><p class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione]</span></p></li>
      <li class="card min-w-0 shrink-0 basis-[85%] snap-start p-7 sm:basis-[45%] lg:basis-[31%]"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 text-lg leading-relaxed">“[Recensione reale]”</blockquote><p class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione]</span></p></li>
      <li class="card min-w-0 shrink-0 basis-[85%] snap-start p-7 sm:basis-[45%] lg:basis-[31%]"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 text-lg leading-relaxed">“[Recensione reale]”</blockquote><p class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione]</span></p></li>
      <li class="card min-w-0 shrink-0 basis-[85%] snap-start p-7 sm:basis-[45%] lg:basis-[31%]"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 text-lg leading-relaxed">“[Recensione reale]”</blockquote><p class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione]</span></p></li>
    </ul>
  </div>
</section>
<!-- /wp:html -->
