<?php

declare(strict_types=1);

namespace Feesbee\Acf;

use Feesbee\Config;
use Feesbee\Contracts\Service;

/**
 * ACF: i field group sono versionati in acf-json/ (Local JSON).
 * Modificali dall'admin in locale e committa i JSON generati.
 */
final class AcfConfig implements Service
{
    public function register(): void
    {
        add_filter('acf/settings/save_json', static fn (): string => Config::path('acf-json'));
        add_filter('acf/settings/load_json', static function (array $paths): array {
            unset($paths[0]);
            $paths[] = Config::path('acf-json');

            return $paths;
        });

        // In produzione nascondi il pannello ACF: i campi arrivano da acf-json/.
        add_filter('acf/settings/show_admin', static fn (): bool => wp_get_environment_type() !== 'production');

        add_action('admin_notices', $this->missingAcfNotice(...));
    }

    private function missingAcfNotice(): void
    {
        if (function_exists('acf_register_block_type') || !current_user_can('activate_plugins')) {
            return;
        }

        echo '<div class="notice notice-warning"><p>'
            . esc_html__('Il tema Feesbee usa ACF PRO per blocchi e impostazioni: attiva il plugin.', 'feesbee')
            . '</p></div>';
    }
}
