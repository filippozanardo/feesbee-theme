<?php

declare(strict_types=1);

namespace Feesbee\Setup;

use Feesbee\Assets\Vite;
use Feesbee\Contracts\Service;
use Feesbee\Support\Settings;

/**
 * Caratteri e arrotondamento scelti in Impostazioni Feesbee → Aspetto.
 *
 * - Font dei titoli / del testo: una lista breve di font self-hosted (OFL, nessun CDN esterno).
 *   Albert Sans è nel CSS del tema; gli altri hanno un CSS a parte, caricato solo se scelto.
 *   Il browser scarica solo i file dei font usati davvero.
 * - Arrotondamento: scala le variabili --radius-* di Tailwind.
 * Valori di default = nessun CSS in più: il sito resta identico.
 */
final class Typography implements Service
{
    public const string DEFAULT_FONT = 'albert-sans';

    /** slug => [nome mostrato, font-family CSS, file latin da precaricare] */
    public const array FONTS = [
        'albert-sans' => ['Albert Sans (libreria)', '"Albert Sans Variable", "Albert Sans"', 'node_modules/@fontsource-variable/albert-sans/files/albert-sans-latin-wght-normal.woff2'],
        'inter' => ['Inter', '"Inter Variable", "Inter"', 'node_modules/@fontsource-variable/inter/files/inter-latin-wght-normal.woff2'],
        'manrope' => ['Manrope', '"Manrope Variable", "Manrope"', 'node_modules/@fontsource-variable/manrope/files/manrope-latin-wght-normal.woff2'],
        'dm-sans' => ['DM Sans', '"DM Sans Variable", "DM Sans"', 'node_modules/@fontsource-variable/dm-sans/files/dm-sans-latin-wght-normal.woff2'],
        'figtree' => ['Figtree', '"Figtree Variable", "Figtree"', 'node_modules/@fontsource-variable/figtree/files/figtree-latin-wght-normal.woff2'],
    ];

    private const string FALLBACK = 'ui-sans-serif, system-ui, sans-serif';

    /** Raggi della libreria (Tailwind) usati dal tema. */
    private const array RADII = ['xs' => 0.125, 'sm' => 0.25, 'md' => 0.375, 'lg' => 0.5, 'xl' => 0.75, '2xl' => 1.0, '3xl' => 1.5, '4xl' => 2.0];

    /** Fattore per ogni scelta di arrotondamento. */
    private const array RADIUS_SCALE = ['squadrato' => 0.35, 'standard' => 1.0, 'arrotondato' => 1.6];

    private readonly Vite $vite;

    public function __construct(?Vite $vite = null)
    {
        $this->vite = $vite ?? new Vite();
    }

    public function register(): void
    {
        add_action('wp_enqueue_scripts', $this->enqueueFonts(...), 20);
        add_action('enqueue_block_assets', $this->enqueueEditor(...), 20);
        add_action('wp_head', $this->printStyle(...), 21);
    }

    public static function headingFont(): string
    {
        return self::font('font_heading');
    }

    public static function bodyFont(): string
    {
        return self::font('font_body');
    }

    public static function radius(): string
    {
        $value = Settings::get('radius', 'standard');

        return is_string($value) && isset(self::RADIUS_SCALE[$value]) ? $value : 'standard';
    }

    /** File del font del testo da precaricare (percorso sorgente nel manifest di Vite). */
    public static function preloadSource(): string
    {
        return self::FONTS[self::bodyFont()][2];
    }

    /** @return array<string, string> slug => nome, per il campo select */
    public static function choices(): array
    {
        return array_map(static fn (array $font): string => $font[0], self::FONTS);
    }

    public static function css(): string
    {
        $css = '';
        $body = self::bodyFont();
        $heading = self::headingFont();
        $vars = [];
        if ($body !== self::DEFAULT_FONT) {
            $vars['--font-sans'] = self::FONTS[$body][1] . ', ' . self::FALLBACK;
        }
        if ($heading !== $body) {
            $vars['--font-heading'] = self::FONTS[$heading][1] . ', ' . self::FALLBACK;
        }

        $radius = self::radius();
        if ($radius !== 'standard') {
            $scale = self::RADIUS_SCALE[$radius];
            foreach (self::RADII as $name => $rem) {
                $vars['--radius-' . $name] = rtrim(rtrim(number_format($rem * $scale, 3, '.', ''), '0'), '.') . 'rem';
            }
        }

        if ($vars !== []) {
            $css .= ':root{';
            foreach ($vars as $name => $value) {
                $css .= $name . ':' . $value . ';';
            }
            $css .= '}';
        }

        // Squadrato: anche pulsanti e campi perdono la forma a pillola (gli stili brut hanno regole proprie, più forti).
        if ($radius === 'squadrato') {
            $css .= ':is(.btn,.btn-primary,.btn-dark,.btn-outline){border-radius:var(--radius-lg)}';
        }

        return $css;
    }

    /** @return list<string> slug dei font da caricare oltre a quello del tema */
    private static function extraFonts(): array
    {
        return array_values(array_unique(array_filter(
            [self::bodyFont(), self::headingFont()],
            static fn (string $slug): bool => $slug !== self::DEFAULT_FONT,
        )));
    }

    private static function font(string $key): string
    {
        $value = Settings::get($key, self::DEFAULT_FONT);

        return is_string($value) && isset(self::FONTS[$value]) ? $value : self::DEFAULT_FONT;
    }

    private function enqueueFonts(): void
    {
        foreach (self::extraFonts() as $slug) {
            $this->enqueueFont($slug);
        }
    }

    private function enqueueEditor(): void
    {
        if (!is_admin()) {
            return;
        }
        $this->enqueueFonts();
        $css = self::css();
        if ($css !== '' && wp_style_is('feesbee-editor', 'enqueued')) {
            wp_add_inline_style('feesbee-editor', $css);
        }
    }

    private function enqueueFont(string $slug): void
    {
        $url = $this->vite->url('assets/css/fonts/' . $slug . '.css');
        if ($url === null) {
            return;
        }
        if ($this->vite->isHot()) {
            wp_enqueue_script_module('feesbee-font-' . $slug, $url, [], null);
        } else {
            wp_enqueue_style('feesbee-font-' . $slug, $url, [], null);
        }
    }

    private function printStyle(): void
    {
        $css = self::css();
        if ($css !== '') {
            // Solo valori dalle liste qui sopra: niente input libero.
            echo '<style id="feesbee-typography">' . $css . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput
        }
    }
}
