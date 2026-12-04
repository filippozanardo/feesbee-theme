<?php

declare(strict_types=1);

namespace Feesbee\Setup;

use Feesbee\Config;
use Feesbee\Contracts\Service;

/**
 * Supporti del tema, menu, dimensioni immagini, tipi di file.
 */
final class ThemeSetup implements Service
{
    /** Posizioni menu: slug => etichetta. */
    public const array MENUS = [
        'primary' => 'Menu principale (mega menu)',
        'footer' => 'Footer — colonne',
        'legal' => 'Footer — note legali',
    ];

    public function register(): void
    {
        add_action('after_setup_theme', $this->setup(...));
        add_filter('upload_mimes', $this->mimeTypes(...));
        add_filter('wp_img_tag_add_auto_sizes', '__return_true');
    }

    private function setup(): void
    {
        load_theme_textdomain(Config::TEXT_DOMAIN, Config::path('languages'));

        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('responsive-embeds');
        add_theme_support('align-wide');
        add_theme_support('editor-styles');
        add_theme_support('html5', [
            'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets',
        ]);
        add_post_type_support('page', 'excerpt');

        // Niente pattern e template di blocco del core: le pagine si compongono con i blocchi Feesbee.
        remove_theme_support('core-block-patterns');

        register_nav_menus(array_map(
            static fn (string $label): string => __($label, 'feesbee'),
            self::MENUS,
        ));

        add_image_size('card', 800, 500, true);
        add_image_size('hero', 1600, 0, false);
    }

    /**
     * @param array<string, string> $mimes
     * @return array<string, string>
     */
    private function mimeTypes(array $mimes): array
    {
        // SVG solo per chi può già scrivere HTML non filtrato (gli SVG possono contenere script).
        if (current_user_can('unfiltered_html')) {
            $mimes['svg'] = 'image/svg+xml';
        }
        $mimes['webp'] = 'image/webp';
        $mimes['avif'] = 'image/avif';

        return $mimes;
    }
}
