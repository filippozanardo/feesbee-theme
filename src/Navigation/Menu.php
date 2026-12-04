<?php

declare(strict_types=1);

namespace Feesbee\Navigation;

/**
 * Legge un menu di WordPress come albero di MenuItem.
 *
 * Al posto di un Walker: header e footer della libreria hanno markup molto diversi tra
 * desktop (mega menu) e mobile (details/summary), quindi l'albero viene reso dai template.
 *
 * Mega menu (posizione "primary"):
 *   livello 1  voce del menu; se ha figli diventa un pulsante che apre un pannello
 *   livello 2  colonna (con figli) o scheda/link (senza figli). La "Descrizione" fa da sottotitolo.
 *   livello 3  link dentro la colonna
 *   Classi CSS sulla voce di livello 1: mega-columns | mega-cards | mega-links
 *   Classi CSS sulla voce di livello 2: mega-promo (scheda scura in evidenza), mega-footer (barra in fondo al pannello), mega-highlight (scheda burro)
 */
final class Menu
{
    /** @var array<string, list<MenuItem>> */
    private static array $cache = [];

    /**
     * @return list<MenuItem>
     */
    public static function tree(string $location): array
    {
        if (isset(self::$cache[$location])) {
            return self::$cache[$location];
        }

        $locations = get_nav_menu_locations();
        $menuId = $locations[$location] ?? 0;
        $items = $menuId ? wp_get_nav_menu_items($menuId, ['update_post_term_cache' => false]) : [];
        if (!is_array($items) || $items === []) {
            return self::$cache[$location] = [];
        }

        // Classi "current-menu-item" ecc. come nel walker standard.
        _wp_menu_item_classes_by_context($items);

        $byParent = [];
        foreach ($items as $item) {
            $byParent[(int) $item->menu_item_parent][] = $item;
        }

        return self::$cache[$location] = self::build($byParent, 0);
    }

    public static function exists(string $location): bool
    {
        return self::tree($location) !== [];
    }

    /**
     * @param array<int, list<\WP_Post>> $byParent
     * @return list<MenuItem>
     */
    private static function build(array $byParent, int $parentId): array
    {
        $out = [];
        foreach ($byParent[$parentId] ?? [] as $post) {
            /** @var \WP_Post&object{ID:int,title:string,url:string,description:string,classes:array<int,string>,target:string,current:bool} $post */
            $classes = array_values(array_filter(array_map('strval', (array) $post->classes)));
            $item = new MenuItem(
                id: (int) $post->ID,
                title: (string) $post->title,
                url: (string) $post->url,
                description: trim((string) $post->description),
                classes: $classes,
                target: (string) $post->target,
                current: (bool) $post->current || in_array('current-menu-ancestor', $classes, true),
            );
            $out[] = $item->withChildren(self::build($byParent, (int) $post->ID));
        }

        return $out;
    }
}
