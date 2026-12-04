<?php

/**
 * Feesbee — bootstrap del tema.
 *
 * Tutta la logica vive in classi PSR-4 dentro src/ (namespace Feesbee\).
 * Qui solo: controllo requisiti, autoload, avvio dei servizi.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

if (version_compare(PHP_VERSION, '8.3', '<')) {
    add_action('admin_notices', static function (): void {
        echo '<div class="notice notice-error"><p>'
            . esc_html__('Il tema Feesbee richiede PHP 8.3 o superiore.', 'feesbee')
            . '</p></div>';
    });
    return;
}

$feesbeeAutoload = __DIR__ . '/vendor/autoload.php';

if (is_readable($feesbeeAutoload)) {
    require_once $feesbeeAutoload;
} else {
    // Fallback senza Composer: autoload PSR-4 minimo per Feesbee\ → src/.
    // In produzione usa sempre `composer install --no-dev -o`.
    spl_autoload_register(static function (string $class): void {
        $prefix = 'Feesbee\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }
        $file = __DIR__ . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (is_readable($file)) {
            require_once $file;
        }
    });
}

\Feesbee\Theme::boot();
