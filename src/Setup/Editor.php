<?php

declare(strict_types=1);

namespace Feesbee\Setup;

use Feesbee\Config;
use Feesbee\Contracts\Service;

/**
 * Editor a blocchi: solo i blocchi utili, categoria "Feesbee" in cima.
 * I blocchi Feesbee (ACF) sono le sezioni della libreria v4.
 */
final class Editor implements Service
{
    /** Blocchi core ammessi oltre a quelli feesbee/*. Per il testo degli articoli. */
    private const array CORE_BLOCKS = [
        'core/paragraph', 'core/heading', 'core/list', 'core/list-item', 'core/quote',
        'core/image', 'core/table', 'core/separator', 'core/buttons', 'core/button',
        'core/embed', 'core/html', 'core/shortcode', 'core/details', 'core/block',
    ];

    public function register(): void
    {
        add_filter('block_categories_all', $this->categories(...));
        add_filter('allowed_block_types_all', $this->allowedBlocks(...), 10, 2);
        add_filter('should_load_separate_core_block_assets', '__return_true');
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
