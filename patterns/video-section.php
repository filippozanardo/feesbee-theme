<?php
/**
 * Title: Video section
 * Slug: feesbee/video-section
 * Categories: feesbee-funzionalita
 * Description: Video grande con capitoli cliccabili. Per tutorial o una demo lunga.
 * Keywords: feesbee, video, section
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-24">
  <h2 class="text-4xl font-bold md:text-5xl">Guarda Feesbee in 3 minuti</h2>
  <div class="mt-10 grid gap-6 lg:grid-cols-[1.6fr_1fr]">
    <div class="overflow-hidden rounded-[22px] bg-ink">
      <video class="aspect-video w-full" controls preload="none" poster="https://feesbee.com/wp-content/uploads/2026/04/hero-image.png" data-chapter-video>
        <source src="https://feesbee.com/wp-content/uploads/2026/03/demo.mp4" type="video/mp4">
      </video>
    </div>
    <ol class="space-y-2" aria-label="Capitoli">
      <li><button type="button" class="flex w-full items-center justify-between gap-4 rounded-xl border border-line bg-white p-4 text-left hover:border-ink" data-chapter="0"><span class="font-semibold">Panoramica</span><span class="text-sm text-muted">0:00</span></button></li>
      <li><button type="button" class="flex w-full items-center justify-between gap-4 rounded-xl border border-line bg-white p-4 text-left hover:border-ink" data-chapter="[30]"><span class="font-semibold">Creare una fattura</span><span class="text-sm text-muted">[0:30]</span></button></li>
      <li><button type="button" class="flex w-full items-center justify-between gap-4 rounded-xl border border-line bg-white p-4 text-left hover:border-ink" data-chapter="[90]"><span class="font-semibold">Fatture passive</span><span class="text-sm text-muted">[1:30]</span></button></li>
      <li><button type="button" class="flex w-full items-center justify-between gap-4 rounded-xl border border-line bg-white p-4 text-left hover:border-ink" data-chapter="[140]"><span class="font-semibold">Previsione imposte</span><span class="text-sm text-muted">[2:20]</span></button></li>
    </ol>
  </div>
</section>
<!-- /wp:html -->
