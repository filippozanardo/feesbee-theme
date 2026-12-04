<?php

/**
 * Articolo / guida (pagina "articolo" della libreria: hero-minimal → prose-article → blog-cards → cta-band).
 */

declare(strict_types=1);

use Feesbee\Support\View;

get_header();

while (have_posts()) :
    the_post();
    View::section('hero-minimal', ['subtitle' => has_excerpt() ? get_the_excerpt() : '']);
    ?>
    <article class="mx-auto grid max-w-7xl gap-12 px-6 pb-20 lg:grid-cols-[220px_1fr]">
        <aside class="hidden text-sm lg:sticky lg:top-28 lg:block lg:self-start">
            <p class="font-bold"><?php esc_html_e('In questa guida', 'feesbee'); ?></p>
            <?php /* Indice: popolalo da JS o con un plugin TOC; resta vuoto senza titoli H2. */ ?>
            <ol class="mt-4 space-y-2 text-stone-text" data-toc></ol>
        </aside>
        <div class="prose prose-lg prose-feesbee max-w-3xl">
            <?php the_content(); ?>
            <div class="not-prose mt-10 flex items-center gap-4 border-t border-line pt-6">
                <?= get_avatar(get_the_author_meta('ID'), 48, '', '', ['class' => 'size-12 rounded-full']) ?>
                <div>
                    <p class="font-semibold"><?php the_author(); ?></p>
                    <p class="text-sm text-muted"><?php esc_html_e('Aggiornato il', 'feesbee'); ?> <time datetime="<?= esc_attr((string) get_the_modified_date('c')) ?>"><?= esc_html((string) get_the_modified_date()) ?></time></p>
                </div>
            </div>
        </div>
    </article>
    <?php
    View::section('blog-cards', ['title' => __('Leggi anche', 'feesbee'), 'exclude' => get_the_ID()]);
    View::section('cta-band');
endwhile;

get_footer();
