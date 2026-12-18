<?php

declare(strict_types=1);

namespace Feesbee\Setup;

use Feesbee\Acf\OptionsPages;
use Feesbee\Contracts\Service;
use Feesbee\Support\Settings;

/**
 * Colori principali modificabili da Impostazioni Feesbee → Aspetto.
 *
 * Campo vuoto = colore della libreria (assets/css/app.css). Per ogni colore scelto il tema
 * riscrive solo le variabili CSS di Tailwind che ne dipendono, ricavando le sfumature con
 * color-mix() in oklch, così chiaro/scuro, bande scure (.bg-ink) e stili brut restano coerenti.
 * Lo stesso CSS entra nell'editor a blocchi, per anteprime fedeli.
 */
final class Colors implements Service
{
    /** Valori della libreria, usati per i controlli di contrasto quando un campo è vuoto. */
    public const array DEFAULTS = [
        'color_accent' => '#F5B800',
        'color_ink' => '#1F1D1A',
        'color_paper' => '#FCFBF8',
        'color_sand' => '#F5F2EA',
        'color_dark_paper' => '#141311',
        'color_dark_ink' => '#F2EFE8',
    ];

    public function register(): void
    {
        add_action('wp_head', $this->printStyle(...), 20);
        add_action('enqueue_block_assets', $this->editorStyle(...), 20);
        add_action('admin_notices', $this->contrastNotice(...));
    }

    /** Hex sicuro (#RRGGBB) oppure null: qualunque altro valore viene ignorato. */
    public static function hex(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }
        $value = trim($value);
        if (preg_match('/^#?([0-9a-f]{3})$/i', $value, $m) === 1) {
            $value = '#' . $m[1][0] . $m[1][0] . $m[1][1] . $m[1][1] . $m[1][2] . $m[1][2];
        }

        return preg_match('/^#?([0-9a-f]{6})$/i', $value, $m) === 1 ? '#' . strtoupper($m[1]) : null;
    }

    /** @return array<string, string> solo i colori impostati e validi */
    public static function chosen(): array
    {
        $out = [];
        foreach (array_keys(self::DEFAULTS) as $key) {
            $hex = self::hex(Settings::get($key));
            if ($hex !== null) {
                $out[$key] = $hex;
            }
        }

        return $out;
    }

    /** CSS con le variabili da sovrascrivere ('' se nessun colore è stato cambiato). */
    public static function css(): string
    {
        $c = self::chosen();
        if ($c === []) {
            return '';
        }

        $a = $c['color_accent'] ?? null;
        $ink = $c['color_ink'] ?? null;
        $paper = $c['color_paper'] ?? null;
        $sand = $c['color_sand'] ?? null;
        $darkPaper = $c['color_dark_paper'] ?? null;
        $darkInk = $c['color_dark_ink'] ?? null;
        $darkBase = $darkPaper ?? self::DEFAULTS['color_dark_paper'];

        $root = [];      // uguali in chiaro e in scuro
        $light = [];     // tema chiaro e bande scure dentro il tema scuro
        $lightSand = []; // come sopra, ma non nello stile pesante (che ha sfondi suoi)
        $dark = [];
        $darkSand = [];
        $rules = [];

        if ($a !== null) {
            $onHoney = self::contrast($a, $ink ?? self::DEFAULTS['color_ink']) >= self::contrast($a, '#FFFFFF')
                ? ($ink ?? self::DEFAULTS['color_ink'])
                : '#FFFFFF';
            $root += [
                '--color-honey-500' => $a,
                '--color-honey-400' => self::mix($a, 80, 'white'),
                '--color-honey-600' => self::mix($a, 88, 'black'),
                '--color-honey-200' => self::mix($a, 45, 'white'),
                '--color-on-honey' => $onHoney,
            ];
            $light += [
                '--color-honey-50' => self::mix($a, 6, 'white'),
                '--color-honey-100' => self::mix($a, 16, 'white'),
                '--color-honey-300' => self::mix($a, 55, 'white'),
                '--color-honey-700' => self::mix($a, 48, 'black'),
                '--color-honey-800' => self::mix($a, 42, 'black'),
            ];
            $dark += [
                '--color-honey-50' => self::mix($a, 12, $darkBase),
                '--color-honey-100' => self::mix($a, 18, $darkBase),
                '--color-honey-300' => self::mix($a, 42, $darkBase),
                '--color-honey-700' => self::mix($a, 85, 'white'),
                '--color-honey-800' => self::mix($a, 65, 'white'),
            ];
            // Evidenziatore a pennello: SVG con il nuovo colore al posto del giallo.
            $rules[] = '.hl{background-image:' . self::brush($a, 'M3 18 C 90 8, 200 24, 397 12 L 395 34 C 250 40, 120 32, 5 38 Z') . '}';
            $rules[] = '.hl-dark{background-image:' . self::brush($a, 'M3 5 C 90 1, 200 8, 397 3 L 395 36 C 250 40, 120 34, 5 38 Z') . '}';
            // Stile pesante: sfondi sezione tinti del colore principale.
            $rules[] = 'html.brut-heavy:not(.dark){--color-sand:' . self::mix($a, 30, 'white') . ';--color-sand-2:' . self::mix($a, 45, 'white') . '}';
            $rules[] = 'html.dark.brut-heavy{--color-sand:' . self::mix($a, 18, $darkBase) . ';--color-sand-2:' . self::mix($a, 24, $darkBase) . '}';
        }

        if ($ink !== null) {
            $light += [
                '--color-ink' => $ink,
                '--color-ink-800' => self::mix($ink, 92, 'white'),
                '--color-ink-700' => self::mix($ink, 82, 'white'),
                '--color-stone-text' => self::mix($ink, 78, 'white'),
                '--color-muted' => self::mix($ink, 68, 'white'),
            ];
            $root['--color-muted-dark'] = self::mix($ink, 30, 'white');
            $rules[] = 'html.dark .bg-ink{background-color:' . $ink . '}';
        }

        if ($paper !== null) {
            $light['--color-paper'] = $paper;
            $rules[] = '.bg-ink,html.dark .bg-ink{--brut-c:' . $paper . '}';
        }

        if ($sand !== null) {
            $lightSand += [
                '--color-sand' => $sand,
                '--color-sand-2' => self::mix($sand, 96, 'black'),
                '--color-line' => self::mix($sand, 93, 'black'),
                '--color-line-strong' => self::mix($sand, 85, 'black'),
            ];
        }

        if ($darkPaper !== null) {
            $dark += [
                '--color-paper' => $darkPaper,
                '--color-white' => self::mix($darkPaper, 96, 'white'),
                '--color-line' => self::mix($darkPaper, 82, 'white'),
                '--color-line-strong' => self::mix($darkPaper, 72, 'white'),
            ];
            $darkSand += [
                '--color-sand' => self::mix($darkPaper, 96, 'white'),
                '--color-sand-2' => self::mix($darkPaper, 92, 'white'),
            ];
        }

        if ($darkInk !== null) {
            $dark += [
                '--color-ink' => $darkInk,
                '--color-stone-text' => self::mix($darkInk, 86, 'black'),
                '--color-muted' => self::mix($darkInk, 68, 'black'),
            ];
        }

        // Specificità più alta di .dark / .dark .bg-ink di app.css, e stampato dopo.
        $out = self::block(':root', $root)
            . self::block('html:not(.dark),html.dark .bg-ink', $light)
            . self::block('html:not(.dark,.brut-heavy),html.dark .bg-ink', $lightSand)
            . self::block('html.dark', $dark)
            . self::block('html.dark:not(.brut-heavy)', $darkSand)
            . implode('', $rules);

        return $out;
    }

    /**
     * Problemi di contrasto (WCAG) con i colori attuali. Solo avvisi: il salvataggio non è mai bloccato.
     *
     * @return list<string>
     */
    public static function contrastIssues(): array
    {
        $c = self::chosen() + self::DEFAULTS;
        $a = $c['color_accent'];
        $onHoney = self::contrast($a, $c['color_ink']) >= self::contrast($a, '#FFFFFF') ? $c['color_ink'] : '#FFFFFF';

        $checks = [
            ['Testo (antracite) su sfondo pagina', $c['color_ink'], $c['color_paper'], 4.5],
            ['Testo (antracite) su sfondo sezioni', $c['color_ink'], $c['color_sand'], 4.5],
            ['Testo dei pulsanti sul colore principale', $onHoney, $a, 4.5],
            ['Colore principale su sfondo pagina (pulsanti e evidenze)', $a, $c['color_paper'], 1.5],
            ['Colore principale sulle bande scure', $a, $c['color_ink'], 3.0],
            ['Tema scuro: testo su sfondo', $c['color_dark_ink'], $c['color_dark_paper'], 4.5],
        ];

        $issues = [];
        foreach ($checks as [$label, $fg, $bg, $min]) {
            $ratio = self::contrast($fg, $bg);
            if ($ratio < $min) {
                $issues[] = sprintf('%s: contrasto %s:1 (consigliato almeno %s:1).', $label, number_format($ratio, 2, ',', ''), number_format($min, 1, ',', ''));
            }
        }

        return $issues;
    }

    /** Rapporto di contrasto WCAG 2 tra due hex. */
    public static function contrast(string $a, string $b): float
    {
        $la = self::luminance($a);
        $lb = self::luminance($b);

        return (max($la, $lb) + 0.05) / (min($la, $lb) + 0.05);
    }

    private static function luminance(string $hex): float
    {
        $hex = ltrim($hex, '#');
        $lum = 0.0;
        foreach ([0.2126, 0.7152, 0.0722] as $i => $weight) {
            $c = hexdec(substr($hex, $i * 2, 2)) / 255;
            $c = $c <= 0.04045 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
            $lum += $weight * $c;
        }

        return $lum;
    }

    private static function mix(string $color, int $percent, string $with): string
    {
        return sprintf('color-mix(in oklch,%s %d%%,%s)', $color, $percent, $with);
    }

    private static function brush(string $hex, string $path): string
    {
        $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 40' preserveAspectRatio='none'><path d='" . $path . "' fill='" . $hex . "'/></svg>";

        return 'url("data:image/svg+xml,' . rawurlencode($svg) . '")';
    }

    /** @param array<string, string> $vars */
    private static function block(string $selector, array $vars): string
    {
        if ($vars === []) {
            return '';
        }
        $body = '';
        foreach ($vars as $name => $value) {
            $body .= $name . ':' . $value . ';';
        }

        return $selector . '{' . $body . '}';
    }

    private function printStyle(): void
    {
        $css = self::css();
        if ($css !== '') {
            // I valori sono hex validati e testo fisso: niente da sfuggire oltre a questo.
            echo '<style id="feesbee-colors">' . str_replace('</', '<\/', $css) . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput
        }
    }

    private function editorStyle(): void
    {
        if (!is_admin()) {
            return;
        }
        $css = self::css();
        if ($css !== '' && wp_style_is('feesbee-editor', 'enqueued')) {
            wp_add_inline_style('feesbee-editor', $css);
        }
    }

    private function contrastNotice(): void
    {
        $page = isset($_GET['page']) ? sanitize_key((string) wp_unslash($_GET['page'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification
        if ($page !== OptionsPages::SLUG || !current_user_can('edit_theme_options')) {
            return;
        }
        $issues = self::contrastIssues();
        if ($issues === []) {
            return;
        }

        echo '<div class="notice notice-warning"><p><strong>Colori: attenzione al contrasto.</strong> '
            . 'Il sito si legge peggio con questi colori. Puoi salvare comunque.</p><ul style="list-style:disc;margin-left:1.5em">';
        foreach ($issues as $issue) {
            echo '<li>' . esc_html($issue) . '</li>';
        }
        echo '</ul></div>';
    }
}
