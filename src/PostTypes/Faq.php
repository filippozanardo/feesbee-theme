<?php

declare(strict_types=1);

namespace Feesbee\PostTypes;

use Feesbee\Taxonomies\FaqCategoria;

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

    /**
     * FAQ pubblicate nell'ordine delle sezioni, opzionalmente di una categoria.
     *
     * @param int $category id del termine di FaqCategoria (0 = tutte)
     * @param int $limit -1 = tutte
     * @return list<\WP_Post>
     */
    public static function posts(int $category = 0, int $limit = -1): array
    {
        $query = [
            'post_type' => self::NAME,
            'posts_per_page' => $limit,
            'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
            'no_found_rows' => true,
        ];
        if ($category > 0) {
            $query['tax_query'] = [['taxonomy' => FaqCategoria::NAME, 'terms' => $category]];
        }

        return array_values(get_posts($query));
    }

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
