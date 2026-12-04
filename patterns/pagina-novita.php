<?php
/**
 * Title: Pagina — Novità (changelog)
 * Slug: feesbee/pagina-novita
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-minimal, changelog, cta-email.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 pt-10 pb-12 md:pt-14">
  <nav aria-label="Percorso" class="text-sm text-muted"><ol class="flex flex-wrap gap-2"><li><a href="/" class="hover:text-ink">Home</a></li><li aria-hidden="true">/</li><li aria-current="page" class="text-ink">Novità</li></ol></nav>
  <h1 class="mt-10 max-w-4xl text-4xl leading-[1.04] font-extrabold md:text-6xl">Novità di Feesbee</h1>
  <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-text md:text-xl">Le funzioni nuove e i miglioramenti, man mano che li rilasciamo.</p>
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
  <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-8 rounded-2xl border border-line bg-white p-8 md:p-10">
    <div class="max-w-md"><h2 class="text-2xl font-bold md:text-3xl">Guide e novità, una volta al mese</h2><p class="mt-2 text-stone-text">Scadenze fiscali, novità di Feesbee e guide pratiche. Niente spam.</p></div>
    <form action="[ACTION NEWSLETTER]" method="post" class="flex w-full max-w-md flex-wrap gap-3" data-form>
      <label for="ce-email" class="sr-only">La tua email</label>
      <input id="ce-email" name="email" type="email" autocomplete="email" required placeholder="nome@esempio.it" class="min-h-12 min-w-0 flex-1 rounded-full border border-line bg-paper px-5 text-base">
      <button type="submit" class="btn-dark">Iscriviti</button>
      <p hidden tabindex="-1" class="w-full rounded-xl bg-ok-bg px-4 py-3 text-sm font-semibold text-ok-fg" data-form-ok>Fatto! Controlla la tua email per confermare.</p>
    </form>
  </div>
</section>
<!-- /wp:html -->
