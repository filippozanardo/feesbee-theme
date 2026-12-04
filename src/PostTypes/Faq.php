<?php

declare(strict_types=1);

namespace Feesbee\PostTypes;

/**
 * Domande frequenti (sezioni faq, faq-categories). Categorie: Taxonomies\FaqCategoria.
 * Nessuna pagina singola: le FAQ si mostrano solo dentro le sezioni.
 */
final class Faq extends PostType
{
    public const string NAME = 'faq';
    public const string SLUG = 'faq';
    public const string SINGULAR = 'FAQ';
    public const string PLURAL = 'FAQ';
    public const string GENDER = 'f';
    public const string ICON = 'dashicons-editor-help';

    protected function args(): array
    {
        return [
            'publicly_queryable' => false,
            'has_archive' => false,
            'exclude_from_search' => true,
            'supports' => ['title', 'editor', 'page-attributes'],
        ];
    }
}
