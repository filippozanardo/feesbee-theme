<?php

declare(strict_types=1);

namespace Feesbee\Setup;

use Feesbee\Contracts\Service;

/**
 * Pagine escluse dai motori di ricerca: meta `_feesbee_noindex` = 1 (es. le varianti di pagina).
 * Aggiunge noindex al meta robots di WordPress; i link restano seguiti.
 * Con Rank Math attivo il robots lo stampa il plugin: vedi Seo\RankMath::robots().
 */
final class Robots implements Service
{
    public const string META = '_feesbee_noindex';

    public function register(): void
    {
        add_filter('wp_robots', $this->robots(...));
    }

    /**
     * @param array<string, bool|string> $robots
     * @return array<string, bool|string>
     */
    private function robots(array $robots): array
    {
        if (is_singular() && get_post_meta((int) get_queried_object_id(), self::META, true) === '1') {
            $robots['noindex'] = true;
            $robots['follow'] = true;
            unset($robots['max-image-preview']);
        }

        return $robots;
    }
}
