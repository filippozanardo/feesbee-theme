<?php

declare(strict_types=1);

namespace Feesbee\Setup;

use Feesbee\Config;
use Feesbee\Contracts\Service;

/**
 * Editor a blocchi: solo i blocchi utili, categoria "Feesbee" in cima.
 * I blocchi Feesbee (ACF) sono le sezioni con campi; tutte le altre sezioni e pagine della libreria
 * sono pattern in patterns/ (registrati da WordPress), raggruppati nelle categorie qui sotto.
 */
final class Editor implements Service
{
    /** Blocchi core ammessi oltre a quelli feesbee/*. Per il testo degli articoli. */
    private const array CORE_BLOCKS = [
        'core/paragraph', 'core/heading', 'core/list', 'core/list-item', 'core/quote',
        'core/image', 'core/table', 'core/separator', 'core/buttons', 'core/button',
        'core/embed', 'core/html', 'core/shortcode', 'core/details', 'core/block',
    ];

    /** Categorie dei pattern (slug => nome), nello stesso ordine del catalogo della libreria. */
    private const array PATTERN_CATEGORIES = [
        'feesbee-pagine' => 'Feesbee · Pagine complete',
        'feesbee-distintivi' => 'Feesbee · Segni distintivi',
        'feesbee-struttura' => 'Feesbee · Struttura',
        'feesbee-hero' => 'Feesbee · Hero',
        'feesbee-funzionalita' => 'Feesbee · Funzionalità',
        'feesbee-cta' => 'Feesbee · Call to action',
        'feesbee-prezzi' => 'Feesbee · Prezzi e confronto',
        'feesbee-fiducia' => 'Feesbee · Fiducia e azienda',
        'feesbee-contenuti' => 'Feesbee · Contenuti e assistenza',
        'feesbee-strumenti' => 'Feesbee · Strumenti e moduli',
    ];

    public function register(): void
    {
        add_action('init', $this->patternCategories(...), 9);
        add_filter('block_categories_all', $this->categories(...));
        add_filter('allowed_block_types_all', $this->allowedBlocks(...), 10, 2);
        add_filter('should_load_separate_core_block_assets', '__return_true');
    }

    private function patternCategories(): void
    {
        foreach (self::PATTERN_CATEGORIES as $slug => $label) {
            register_block_pattern_category($slug, ['label' => $label]);
        }
    }

    /**
     * @param array<int, array<string, mixed>> $categories
     * @return array<int, array<string, mixed>>
     */
    private function categories(array $categories): array
    {
        array_unshift($categories, [
            'slug' => Config::BLOCK_NAMESPACE,
            'title' => 'Feesbee',
            'icon' => null,
        ]);

        return $categories;
    }

    /**
     * @param bool|array<int, string> $allowed
     * @return bool|array<int, string>
     */
    private function allowedBlocks(bool|array $allowed, \WP_Block_Editor_Context $context): bool|array
    {
        $feesbee = array_values(array_filter(
            array_keys(\WP_Block_Type_Registry::get_instance()->get_all_registered()),
            static fn (string $name): bool => str_starts_with($name, Config::BLOCK_NAMESPACE . '/'),
        ));

        return [...$feesbee, ...self::CORE_BLOCKS];
    }
}
