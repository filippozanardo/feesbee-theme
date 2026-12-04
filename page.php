<?php

/**
 * Pagina: composta nell'editor con i blocchi Feesbee o con i pattern (sezioni e pagine della libreria).
 * Se la pagina non contiene sezioni, mostra titolo + testo in stile prose.
 */

declare(strict_types=1);

use Feesbee\Config;
use Feesbee\Support\View;

get_header();

while (have_posts()) :
    the_post();

    $feesbeeContent = (string) get_post_field('post_content');
    $feesbeeHasSections = str_contains($feesbeeContent, '<!-- wp:' . Config::BLOCK_NAMESPACE . '/')
        || (str_contains($feesbeeContent, '<!-- wp:html -->') && str_contains($feesbeeContent, '<section'));

    if ($feesbeeHasSections) :
        the_content();
    else :
        View::section('hero-minimal', ['subtitle' => has_excerpt() ? get_the_excerpt() : '']);
        ?>
        <div class="mx-auto max-w-7xl px-6 pb-24">
            <div class="prose prose-lg prose-feesbee max-w-3xl"><?php the_content(); ?></div>
        </div>
        <?php
    endif;
endwhile;

get_footer();
