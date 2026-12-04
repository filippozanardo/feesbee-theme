<?php
/**
 * Title: Features tabs
 * Slug: feesbee/features-tabs
 * Categories: feesbee-funzionalita
 * Description: Tour a schede su fondo scuro (tastiera: frecce sinistra/destra). Per spiegare un flusso in passi.
 * Keywords: feesbee, features, tabs
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="bg-ink px-6 py-24 text-paper">
  <div class="mx-auto max-w-7xl">
    <h2 class="max-w-3xl text-4xl leading-[1.05] font-bold md:text-5xl">Dalla bozza alla consegna, in <mark class="hl hl-dark">quattro passi</mark>.</h2>
    <div class="mt-10 flex flex-wrap gap-2" role="tablist" aria-label="Come funziona">
      <button type="button" role="tab" id="ft-tab-1" aria-controls="ft-panel-1" aria-selected="true" class="min-h-12 rounded-full border border-ink-700 px-5 font-semibold aria-selected:border-honey-500 aria-selected:bg-honey-500 aria-selected:text-on-honey" data-tab>1 · Crea</button>
      <button type="button" role="tab" id="ft-tab-2" aria-controls="ft-panel-2" aria-selected="false" tabindex="-1" class="min-h-12 rounded-full border border-ink-700 px-5 font-semibold aria-selected:border-honey-500 aria-selected:bg-honey-500 aria-selected:text-on-honey" data-tab>2 · Controlla</button>
      <button type="button" role="tab" id="ft-tab-3" aria-controls="ft-panel-3" aria-selected="false" tabindex="-1" class="min-h-12 rounded-full border border-ink-700 px-5 font-semibold aria-selected:border-honey-500 aria-selected:bg-honey-500 aria-selected:text-on-honey" data-tab>3 · Invia</button>
    </div>
    <div id="ft-panel-1" role="tabpanel" aria-labelledby="ft-tab-1" class="mt-8 grid items-center gap-10 lg:grid-cols-2">
      <div><h3 class="text-3xl font-bold">Scrivi la fattura come una mail</h3><p class="mt-4 text-lg leading-relaxed text-muted-dark">Scegli il cliente, aggiungi le righe dal catalogo: IVA, bollo e totali si calcolano mentre scrivi.</p></div>
      <div class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-ink-800 p-8 text-center text-muted-dark">[Screenshot passo 1]</div>
    </div>
    <div id="ft-panel-2" role="tabpanel" aria-labelledby="ft-tab-2" hidden class="mt-8 grid items-center gap-10 lg:grid-cols-2">
      <div><h3 class="text-3xl font-bold">Controlla prima di inviare</h3><p class="mt-4 text-lg leading-relaxed text-muted-dark">Totali, IVA, bollo e dati del cliente sotto gli occhi prima dell'invio. [Controllo AI: quando è pronto]</p></div>
      <div class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-ink-800 p-8 text-center text-muted-dark">[Screenshot passo 2]</div>
    </div>
    <div id="ft-panel-3" role="tabpanel" aria-labelledby="ft-tab-3" hidden class="mt-8 grid items-center gap-10 lg:grid-cols-2">
      <div><h3 class="text-3xl font-bold">Un clic e va allo SDI</h3><p class="mt-4 text-lg leading-relaxed text-muted-dark">Feesbee invia la fattura e segue ogni notifica. Se viene scartata, ti spiega perché.</p></div>
      <div class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-ink-800 p-8 text-center text-muted-dark">[Screenshot passo 3]</div>
    </div>
  </div>
</section>
<!-- /wp:html -->
