<?php
/**
 * Title: Pagina — Storia di un cliente
 * Slug: feesbee/pagina-storia-cliente
 * Categories: feesbee-pagine
 * Description: Pagina completa: breadcrumb-bar, case-study, video-testimonial, content-split, cta-checklist.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<nav aria-label="Percorso" class="border-b border-line bg-white px-6 py-3 text-sm text-muted">
  <ol class="mx-auto flex max-w-7xl flex-wrap gap-2"><li><a href="/" class="hover:text-ink">Home</a></li><li aria-hidden="true">/</li><li><a href="[link]" class="hover:text-ink">[Sezione]</a></li><li aria-hidden="true">/</li><li aria-current="page" class="text-ink">[Pagina]</li></ol>
</nav>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-24">
  <div class="grid overflow-hidden rounded-[28px] border border-line bg-white lg:grid-cols-[1fr_1.2fr]">
    <div class="flex min-h-72 items-center justify-center bg-sand text-muted">[Foto del cliente]</div>
    <div class="p-8 md:p-12">
      <p class="eyebrow">Storie di clienti</p>
      <h2 class="mt-3 text-3xl font-bold md:text-4xl">[Nome], [professione]: “[il risultato in una frase]”</h2>
      <dl class="mt-8 grid gap-6 sm:grid-cols-3">
        <div><dt class="text-sm text-muted">Prima</dt><dd class="mt-1 font-semibold">[Situazione]</dd></div>
        <div><dt class="text-sm text-muted">Con Feesbee</dt><dd class="mt-1 font-semibold">[Cosa usa]</dd></div>
        <div><dt class="text-sm text-muted">Risultato</dt><dd class="mt-1 text-2xl font-extrabold">[−4 ore/mese]</dd></div>
      </dl>
      <a href="[link storia]" class="mt-8 inline-block font-semibold underline underline-offset-4">Leggi la storia completa</a>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto grid max-w-7xl items-center gap-10 px-6 py-24 lg:grid-cols-[1.4fr_1fr]">
  <div class="flex aspect-video items-center justify-center rounded-[22px] bg-ink text-muted-dark">[Video testimonianza, con sottotitoli]</div>
  <div>
    <p class="text-honey-600" aria-hidden="true">★★★★★</p>
    <blockquote class="mt-4 text-2xl leading-snug font-bold">“[Frase chiave della testimonianza.]”</blockquote>
    <p class="mt-6"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione, città]</span></p>
    <details class="mt-6 text-sm text-stone-text"><summary class="cursor-pointer font-semibold text-ink">Leggi la trascrizione</summary><p class="mt-2">[Trascrizione]</p></details>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 lg:grid-cols-2">
  <div>
    <h2 class="text-3xl font-bold md:text-4xl">[Titolo della sezione]</h2>
    <p class="mt-4 text-lg leading-relaxed text-stone-text">[Due o tre frasi. Una sola idea per sezione.]</p>
    <a href="[link]" class="mt-6 inline-block font-semibold underline underline-offset-4">[Link d'approfondimento]</a>
  </div>
  <div class="flex aspect-[4/3] items-center justify-center rounded-[22px] border border-line bg-sand text-muted">[Immagine 1200×900]</div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-24">
  <div class="grid items-center gap-10 rounded-[28px] border border-line bg-white p-8 md:p-14 lg:grid-cols-2">
    <div><h2 class="text-4xl font-bold">Per iniziare ti servono solo <mark class="hl">tre cose</mark></h2><a href="https://app.feesbee.com/register" class="btn-primary mt-8 h-14 px-8 text-[17px]">Crea l'account</a></div>
    <ol class="space-y-4">
      <li class="flex items-center gap-4 rounded-xl bg-sand p-4"><span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-ink font-bold text-honey-400">1</span>Un indirizzo email</li>
      <li class="flex items-center gap-4 rounded-xl bg-sand p-4"><span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-ink font-bold text-honey-400">2</span>La tua partita IVA</li>
      <li class="flex items-center gap-4 rounded-xl bg-sand p-4"><span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-ink font-bold text-honey-400">3</span>Cinque minuti</li>
    </ol>
  </div>
</section>
<!-- /wp:html -->
