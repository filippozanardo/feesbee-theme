<?php
/**
 * Title: Features tabs vertical
 * Slug: feesbee/features-tabs-vertical
 * Categories: feesbee-funzionalita
 * Description: Schede verticali a sinistra con contenuto a destra (frecce su/giù). Per molte funzioni nello stesso spazio.
 * Keywords: feesbee, features, tabs, vertical
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-24">
  <h2 class="text-4xl font-bold md:text-5xl">Un pannello per tutto</h2>
  <div class="mt-12 grid gap-8 lg:grid-cols-[300px_1fr]">
    <div class="flex flex-col gap-2" role="tablist" aria-label="Aree di Feesbee" aria-orientation="vertical">
      <button type="button" role="tab" id="tv-tab-1" aria-controls="tv-panel-1" aria-selected="true" class="rounded-xl border border-line bg-white p-4 text-left aria-selected:border-ink aria-selected:bg-honey-50" data-tab><span class="block font-bold">Fatture</span><span class="text-sm text-muted">Attive, passive, documenti</span></button>
      <button type="button" role="tab" id="tv-tab-2" aria-controls="tv-panel-2" aria-selected="false" tabindex="-1" class="rounded-xl border border-line bg-white p-4 text-left aria-selected:border-ink aria-selected:bg-honey-50" data-tab><span class="block font-bold">Anagrafiche</span><span class="text-sm text-muted">Clienti, fornitori, catalogo</span></button>
      <button type="button" role="tab" id="tv-tab-3" aria-controls="tv-panel-3" aria-selected="false" tabindex="-1" class="rounded-xl border border-line bg-white p-4 text-left aria-selected:border-ink aria-selected:bg-honey-50" data-tab><span class="block font-bold">Controllo</span><span class="text-sm text-muted">Dashboard, report, imposte</span></button>
    </div>
    <div>
      <div id="tv-panel-1" role="tabpanel" aria-labelledby="tv-tab-1"><div class="flex aspect-[16/10] items-center justify-center rounded-[22px] border border-line bg-sand text-muted">[Screenshot fatture]</div></div>
      <div id="tv-panel-2" role="tabpanel" aria-labelledby="tv-tab-2" hidden><div class="flex aspect-[16/10] items-center justify-center rounded-[22px] border border-line bg-sand text-muted">[Screenshot anagrafiche]</div></div>
      <div id="tv-panel-3" role="tabpanel" aria-labelledby="tv-tab-3" hidden><div class="flex aspect-[16/10] items-center justify-center rounded-[22px] border border-line bg-sand text-muted">[Screenshot controllo]</div></div>
    </div>
  </div>
</section>
<!-- /wp:html -->
