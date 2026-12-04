<?php

declare(strict_types=1);

namespace Feesbee;

/**
 * Costanti e percorsi del tema in un unico posto.
 */
final class Config
{
    public const string TEXT_DOMAIN = 'feesbee';
    public const string MIN_PHP = '8.3';

    /** URL dell'applicazione (usati da header, CTA e blocchi; sovrascrivibili da Impostazioni Feesbee). */
    public const string APP_URL = 'https://app.feesbee.com';
    public const string APP_LOGIN_URL = self::APP_URL . '/login';
    public const string APP_REGISTER_URL = self::APP_URL . '/register';

    /** Prefisso dei blocchi ACF (es. feesbee/cta-band). */
    public const string BLOCK_NAMESPACE = 'feesbee';

    public static function version(): string
    {
        $version = wp_get_theme(get_template())->get('Version');

        return is_string($version) && $version !== '' ? $version : '0.0.0';
    }

    public static function path(string $relative = ''): string
    {
        return get_theme_file_path($relative);
    }

    public static function uri(string $relative = ''): string
    {
        return get_theme_file_uri($relative);
    }

    public static function isDebug(): bool
    {
        return defined('WP_DEBUG') && WP_DEBUG;
    }
}
