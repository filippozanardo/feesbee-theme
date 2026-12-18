<?php

declare(strict_types=1);

namespace Feesbee;

use Feesbee\Contracts\Service;

/**
 * Registro dei servizi del tema.
 *
 * Ogni servizio implementa Contracts\Service e aggancia i propri hook in register().
 * Per aggiungere una funzionalità: crea la classe in src/ e aggiungila a SERVICES.
 */
final class Theme
{
    /** @var list<class-string<Service>> */
    private const array SERVICES = [
        // Setup
        Setup\ThemeSetup::class,
        Setup\HeadCleanup::class,
        Setup\Security::class,
        Setup\Editor::class,
        Setup\ColorScheme::class,
        Setup\Colors::class,
        Setup\Typography::class,
        Setup\Robots::class,
        Setup\Images::class,

        // Asset (Vite + Tailwind)
        Assets\Assets::class,

        // Contenuti
        PostTypes\Faq::class,
        PostTypes\Glossario::class,
        PostTypes\Novita::class,
        PostTypes\Recensione::class,
        Taxonomies\FaqCategoria::class,

        // ACF: JSON sync, pagine opzioni, blocchi
        Acf\AcfConfig::class,
        Acf\OptionsPages::class,
        Acf\Blocks::class,

        // Moduli dei blocchi (invio via email)
        Forms\Forms::class,

        // SEO: integrazione con Rank Math (attiva solo col plugin)
        Seo\RankMath::class,
    ];

    private static bool $booted = false;

    public static function boot(): void
    {
        if (self::$booted) {
            return;
        }
        self::$booted = true;

        foreach (self::SERVICES as $class) {
            (new $class())->register();
        }
    }
}
