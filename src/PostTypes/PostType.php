<?php

declare(strict_types=1);

namespace Feesbee\PostTypes;

use Feesbee\Contracts\Service;

/**
 * Base per i custom post type: la sottoclasse dichiara le costanti e, se serve, sovrascrive args().
 *
 * Etichette in italiano: il sito è monolingua. Se diventa multilingua, passale da __().
 */
abstract class PostType implements Service
{
    /** Nome interno (max 20 caratteri). */
    public const string NAME = '';
    /** Slug nell'URL. */
    public const string SLUG = '';
    public const string SINGULAR = '';
    public const string PLURAL = '';
    /** Genere delle etichette: 'm' (nuovo) o 'f' (nuova). */
    public const string GENDER = 'm';
    public const string ICON = 'dashicons-admin-post';

    public function register(): void
    {
        add_action('init', $this->registerPostType(...));
    }

    private function registerPostType(): void
    {
        register_post_type(static::NAME, array_replace_recursive($this->defaults(), $this->args()));
    }

    /**
     * Argomenti specifici del post type (uniti ai default).
     *
     * @return array<string, mixed>
     */
    protected function args(): array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    private function defaults(): array
    {
        $new = static::GENDER === 'f' ? 'Nuova' : 'Nuovo';
        $all = static::GENDER === 'f' ? 'Tutte le' : 'Tutti i';

        return [
            'labels' => [
                'name' => static::PLURAL,
                'singular_name' => static::SINGULAR,
                'menu_name' => static::PLURAL,
                'add_new' => 'Aggiungi',
                'add_new_item' => "{$new} " . mb_strtolower(static::SINGULAR),
                'new_item' => "{$new} " . mb_strtolower(static::SINGULAR),
                'edit_item' => 'Modifica ' . mb_strtolower(static::SINGULAR),
                'view_item' => 'Vedi ' . mb_strtolower(static::SINGULAR),
                'all_items' => "{$all} " . mb_strtolower(static::PLURAL),
                'search_items' => 'Cerca ' . mb_strtolower(static::PLURAL),
                'not_found' => 'Nessun risultato',
                'not_found_in_trash' => 'Nessun risultato nel cestino',
            ],
            'public' => true,
            'show_in_rest' => true,
            'has_archive' => true,
            'menu_icon' => static::ICON,
            'supports' => ['title', 'editor', 'excerpt', 'revisions'],
            'rewrite' => ['slug' => static::SLUG, 'with_front' => false],
        ];
    }
}
