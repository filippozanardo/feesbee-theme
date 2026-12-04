<?php

declare(strict_types=1);

namespace Feesbee\Acf;

use Feesbee\Contracts\Service;

/**
 * Pagine opzioni ACF: dati riusati in tutto il sito (link app, contatti, piani e prezzi).
 * I campi sono in acf-json/group_feesbee_impostazioni.json e group_feesbee_piani.json.
 */
final class OptionsPages implements Service
{
    public const string SLUG = 'feesbee-impostazioni';
    public const string PRICING_SLUG = 'feesbee-piani';

    public function register(): void
    {
        add_action('acf/init', $this->addPages(...));
    }

    private function addPages(): void
    {
        if (!function_exists('acf_add_options_page')) {
            return;
        }

        acf_add_options_page([
            'page_title' => 'Impostazioni Feesbee',
            'menu_title' => 'Feesbee',
            'menu_slug' => self::SLUG,
            'capability' => 'edit_theme_options',
            'icon_url' => 'dashicons-admin-site-alt3',
            'position' => 59,
            'redirect' => false,
            'autoload' => true,
        ]);

        acf_add_options_sub_page([
            'page_title' => 'Piani e prezzi',
            'menu_title' => 'Piani e prezzi',
            'menu_slug' => self::PRICING_SLUG,
            'parent_slug' => self::SLUG,
            'capability' => 'edit_theme_options',
            'autoload' => true,
        ]);
    }
}
