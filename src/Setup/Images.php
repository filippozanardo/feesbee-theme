<?php

declare(strict_types=1);

namespace Feesbee\Setup;

use Feesbee\Contracts\Service;

/**
 * Immagini veloci.
 *
 * - Caricamento: tutte le immagini del tema sono lazy e con decoding async, tranne la prima
 *   immagine di una sezione hero-* della pagina (l'LCP probabile): niente lazy e fetchpriority="high".
 *   Le sezioni si annunciano con Images::enter()/leave() (vedi Support\View::section()).
 *   width e height li mette già wp_get_attachment_image(), così non ci sono salti di layout.
 * - WebP: WordPress genera le miniature dei JPEG e PNG caricati in WebP, se l'editor del server
 *   lo supporta. Il file originale resta com'è. Disattivabile con il filtro 'feesbee/webp_uploads'.
 */
final class Images implements Service
{
    private static ?string $section = null;

    private static bool $priorityUsed = false;

    private static ?bool $webpSupported = null;

    public function register(): void
    {
        add_filter('wp_get_attachment_image_attributes', [self::class, 'attributes'], 20);
        add_filter('image_editor_output_format', [self::class, 'outputFormat']);
    }

    /** Sezione che sta per essere stampata. */
    public static function enter(string $section): void
    {
        self::$section = $section;
    }

    public static function leave(): void
    {
        self::$section = null;
    }

    /**
     * @param array<string, mixed> $attr
     * @return array<string, mixed>
     */
    public static function attributes(array $attr): array
    {
        if (is_admin() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) {
            return $attr;
        }

        if (!self::$priorityUsed && self::$section !== null && str_starts_with(self::$section, 'hero')) {
            self::$priorityUsed = true;
            unset($attr['loading'], $attr['decoding']);
            $attr['fetchpriority'] = 'high';

            return $attr;
        }

        unset($attr['fetchpriority']);
        $attr['loading'] = 'lazy';
        $attr['decoding'] = 'async';

        return $attr;
    }

    /**
     * @param array<string, string> $formats tipo MIME di partenza => tipo MIME delle miniature
     * @return array<string, string>
     */
    public static function outputFormat(array $formats): array
    {
        if (!apply_filters('feesbee/webp_uploads', true) || !self::webpSupported()) {
            return $formats;
        }

        $formats['image/jpeg'] = 'image/webp';
        $formats['image/png'] = 'image/webp';

        return $formats;
    }

    private static function webpSupported(): bool
    {
        if (self::$webpSupported === null) {
            // Prima il valore falso: wp_image_editor_supports() non deve ripassare da qui.
            self::$webpSupported = false;
            self::$webpSupported = wp_image_editor_supports(['mime_type' => 'image/webp']);
        }

        return self::$webpSupported;
    }
}
