<?php

declare(strict_types=1);

namespace Feesbee\Setup;

use Feesbee\Contracts\Service;
use Feesbee\Support\Settings;

/**
 * Tema scuro e stile grafico, come nella libreria.
 *
 * - Tema scuro: classe .dark su <html>. Uno script in testa al <head> la applica prima del primo
 *   disegno (niente lampo bianco): scelta salvata in localStorage, altrimenti tema del sistema.
 * - Stile: classe brut-light / brut-heavy su <html>, scelta in Impostazioni Feesbee → Aspetto.
 *   Con il selettore per i visitatori attivo, la loro scelta (localStorage, chiave fb-style) vince.
 */
final class ColorScheme implements Service
{
    /** Chiave localStorage, la stessa di assets/js/modules/theme.js. */
    public const string STORAGE_KEY = 'fb-theme';

    /** Chiave localStorage dello stile, la stessa di assets/js/modules/style.js. */
    public const string STYLE_KEY = 'fb-style';

    public function register(): void
    {
        add_action('wp_head', $this->printScript(...), 1);
        add_filter('language_attributes', $this->htmlClass(...), 10, 2);
    }

    private function printScript(): void
    {
        wp_print_inline_script_tag(sprintf(
            'try{var t=localStorage.getItem(%s);'
            . 'if(t==="dark"||(!t&&matchMedia("(prefers-color-scheme: dark)").matches))'
            . 'document.documentElement.classList.add("dark")}catch(e){}',
            wp_json_encode(self::STORAGE_KEY),
        ));

        if (Settings::styleSwitcher()) {
            wp_print_inline_script_tag(sprintf(
                'try{var s=localStorage.getItem(%s),c=document.documentElement.classList;'
                . 'if(s){c.remove("brut-light","brut-heavy");if(s==="light"||s==="heavy")c.add("brut-"+s)}}catch(e){}',
                wp_json_encode(self::STYLE_KEY),
            ));
        }
    }

    /** Aggiunge la classe dello stile all'elemento <html> (language_attributes è stampato lì). */
    private function htmlClass(string $output, string $doctype): string
    {
        $class = Settings::styleClass();
        if ($doctype !== 'html' || $class === '' || is_admin()) {
            return $output;
        }

        return $output . ' class="' . esc_attr($class) . '"';
    }
}
