<?php

declare(strict_types=1);

namespace Feesbee\Assets;

use Feesbee\Config;
use Feesbee\Contracts\Service;

/**
 * Carica CSS e JS del tema (frontend ed editor) tramite Vite.
 */
final class Assets implements Service
{
    private const string HANDLE = 'feesbee';

    private const string JS_ENTRY = 'assets/js/app.js';
    private const string CSS_ENTRY = 'assets/css/app.css';
    private const string EDITOR_CSS_ENTRY = 'assets/css/editor.css';

    /** Font del testo (sottoinsieme latin): precaricato, è nel percorso critico di ogni pagina. */
    private const string PRELOAD_FONT = 'node_modules/@fontsource-variable/albert-sans/files/albert-sans-latin-wght-normal.woff2';

    private readonly Vite $vite;

    public function __construct(?Vite $vite = null)
    {
        $this->vite = $vite ?? new Vite();
    }

    public function register(): void
    {
        add_action('wp_enqueue_scripts', $this->enqueueFrontend(...));
        // enqueue_block_assets + is_admin(): così lo stile entra anche nell'iframe dell'editor.
        add_action('enqueue_block_assets', $this->enqueueEditor(...));
        add_action('wp_head', $this->favicon(...), 2);
        add_action('wp_head', $this->preloadFont(...), 1);

        if (!is_admin()) {
            // Il sito non usa jQuery: non caricarlo sul frontend (WP lo rimette se un plugin lo chiede).
            add_action('wp_enqueue_scripts', static function (): void {
                if (!is_customize_preview()) {
                    wp_deregister_script('jquery');
                }
            }, 1);
        }
    }

    private function enqueueFrontend(): void
    {
        if ($this->vite->isHot()) {
            wp_enqueue_script_module('vite-client', $this->vite->devServerUrl() . '/@vite/client', [], null);
        }

        $css = $this->vite->url(self::CSS_ENTRY);
        if ($css !== null) {
            // In sviluppo il CSS è servito come modulo JS da Vite (HMR).
            if ($this->vite->isHot()) {
                wp_enqueue_script_module(self::HANDLE . '-style', $css, [], null);
            } else {
                wp_enqueue_style(self::HANDLE, $css, [], null);
            }
        }

        $js = $this->vite->url(self::JS_ENTRY);
        if ($js !== null) {
            wp_enqueue_script_module(self::HANDLE, $js, [], null);
        }

        // Niente stili dei blocchi core che il tema non usa.
        wp_dequeue_style('global-styles');
    }

    private function enqueueEditor(): void
    {
        if (!is_admin()) {
            return;
        }

        $css = $this->vite->isHot() ? null : $this->vite->url(self::EDITOR_CSS_ENTRY);
        if ($css !== null) {
            wp_enqueue_style(self::HANDLE . '-editor', $css, [], null);
        }
    }

    private function preloadFont(): void
    {
        $font = $this->vite->assetUrl(self::PRELOAD_FONT);
        if ($font !== null) {
            printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url($font));
        }
    }

    private function favicon(): void
    {
        printf(
            '<link rel="icon" href="%s" type="image/svg+xml">' . "\n",
            esc_url(Config::uri('assets/images/logo/favicon.svg')),
        );
    }
}
