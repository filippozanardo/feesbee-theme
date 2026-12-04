<?php

declare(strict_types=1);

namespace Feesbee\Taxonomies;

use Feesbee\Contracts\Service;

/**
 * Base per le tassonomie custom.
 */
abstract class Taxonomy implements Service
{
    public const string NAME = '';
    public const string SLUG = '';
    public const string SINGULAR = '';
    public const string PLURAL = '';

    /**
     * Post type a cui si applica.
     *
     * @return list<string>
     */
    abstract protected function objectTypes(): array;

    public function register(): void
    {
        add_action('init', $this->registerTaxonomy(...));
    }

    private function registerTaxonomy(): void
    {
        register_taxonomy(static::NAME, $this->objectTypes(), array_replace_recursive([
            'labels' => [
                'name' => static::PLURAL,
                'singular_name' => static::SINGULAR,
                'menu_name' => static::PLURAL,
                'all_items' => 'Tutte',
                'edit_item' => 'Modifica',
                'add_new_item' => 'Aggiungi',
                'search_items' => 'Cerca',
                'not_found' => 'Nessun risultato',
            ],
            'hierarchical' => true,
            'public' => true,
            'show_in_rest' => true,
            'show_admin_column' => true,
            'rewrite' => ['slug' => static::SLUG, 'with_front' => false],
        ], $this->args()));
    }

    /**
     * @return array<string, mixed>
     */
    protected function args(): array
    {
        return [];
    }
}
