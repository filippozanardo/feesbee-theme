<?php
/**
 * Title: Pagina — Roadmap pubblica
 * Slug: feesbee/pagina-roadmap
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-minimal, roadmap, changelog, cta-newsletter-dark.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 pt-10 pb-12 md:pt-14">
  <nav aria-label="Percorso" class="text-sm text-muted"><ol class="flex flex-wrap gap-2"><li><a href="/" class="hover:text-ink">Home</a></li><li aria-hidden="true">/</li><li aria-current="page" class="text-ink">Roadmap</li></ol></nav>
  <h1 class="mt-10 max-w-4xl text-4xl leading-[1.04] font-extrabold md:text-6xl">Cosa stiamo costruendo</h1>
  <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-text md:text-xl">Le funzioni in arrivo, in sviluppo e appena rilasciate.</p>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-24">
  <h2 class="text-4xl font-bold md:text-5xl">A cosa stiamo lavorando</h2>
  <div class="mt-12 grid gap-4 md:grid-cols-3">
    <div class="rounded-2xl bg-sand p-6"><p class="flex items-center gap-2 font-bold"><span class="size-2.5 rounded-full bg-ok-fg" aria-hidden="true"></span>Rilasciato</p><ul class="mt-4 space-y-2"><li class="card p-4">[Funzione]</li><li class="card p-4">[Funzione]</li></ul></div>
    <div class="rounded-2xl bg-sand p-6"><p class="flex items-center gap-2 font-bold"><span class="size-2.5 rounded-full bg-honey-500 text-on-honey" aria-hidden="true"></span>In sviluppo</p><ul class="mt-4 space-y-2"><li class="card p-4">[Es. strumenti per commercialisti]</li><li class="card p-4">[Funzione]</li></ul></div>
    <div class="rounded-2xl bg-sand p-6"><p class="flex items-center gap-2 font-bold"><span class="size-2.5 rounded-full bg-line" aria-hidden="true"></span>In programma</p><ul class="mt-4 space-y-2"><li class="card p-4">[Funzione]</li><li class="card p-4">[Funzione]</li></ul></div>
  </div>
  <p class="mt-6 text-stone-text">Hai un'idea? <a href="/contatti/" class="font-semibold text-ink underline">Raccontacela</a>.</p>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-3xl px-6 pb-20">
  <ol class="relative border-l-2 border-line">
    <li class="relative pb-12 pl-8"><span class="absolute top-1.5 -left-[9px] size-4 rounded-full border-4 border-paper bg-honey-500 text-on-honey"></span><p class="text-sm text-muted"><time datetime="2026-12-01">[1 dicembre 2026]</time> · <span class="pill bg-honey-100 text-honey-800">Nuovo</span></p><h2 class="mt-2 text-2xl font-bold">[Nome della novità]</h2><p class="mt-3 leading-relaxed text-stone-text">[Cosa cambia per chi usa Feesbee, in due o tre frasi.]</p><div class="mt-5 flex aspect-[16/9] items-center justify-center rounded-xl border border-line bg-sand text-muted">[Screenshot o GIF]</div></li>
    <li class="relative pb-12 pl-8"><span class="absolute top-1.5 -left-[9px] size-4 rounded-full border-4 border-paper bg-ink"></span><p class="text-sm text-muted"><time datetime="2026-11-15">[15 novembre 2026]</time> · <span class="pill bg-ok-bg text-ok-fg">Migliorato</span></p><h2 class="mt-2 text-2xl font-bold">[Miglioramento]</h2><p class="mt-3 leading-relaxed text-stone-text">[Descrizione breve.]</p></li>
    <li class="relative pl-8"><span class="absolute top-1.5 -left-[9px] size-4 rounded-full border-4 border-paper bg-line"></span><p class="text-sm text-muted"><time datetime="2026-11-01">[1 novembre 2026]</time> · <span class="pill bg-sand text-stone-text">Corretto</span></p><h2 class="mt-2 text-2xl font-bold">[Correzione]</h2><p class="mt-3 leading-relaxed text-stone-text">[Descrizione breve.]</p></li>
  </ol>
</section>
<!-- /wp:html -->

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
