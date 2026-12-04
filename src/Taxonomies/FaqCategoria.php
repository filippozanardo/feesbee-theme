<?php

declare(strict_types=1);

namespace Feesbee\Taxonomies;

use Feesbee\PostTypes\Faq;

/**
 * Categorie delle FAQ (colonna laterale di faq-categories).
 */
final class FaqCategoria extends Taxonomy
{
    public const string NAME = 'faq_categoria';
    public const string SLUG = 'faq-categoria';
    public const string SINGULAR = 'Categoria FAQ';
    public const string PLURAL = 'Categorie FAQ';

    protected function objectTypes(): array
    {
        return [Faq::NAME];
    }

    protected function args(): array
    {
        return ['publicly_queryable' => false];
    }
}
