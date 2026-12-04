<?php

declare(strict_types=1);

namespace Feesbee\Support;

use Feesbee\Config;

/**
 * Lettura delle Impostazioni Feesbee (ACF options) con valori di riserva,
 * così il tema funziona anche prima di compilare le opzioni o senza ACF.
 */
final class Settings
{
    public static function get(string $key, mixed $default = null): mixed
    {
        if (!function_exists('get_field')) {
            return $default;
        }

        $value = get_field($key, 'option');

        return $value === null || $value === '' || $value === false ? $default : $value;
    }

    public static function loginUrl(): string
    {
        return (string) self::get('app_login_url', Config::APP_LOGIN_URL);
    }

    public static function registerUrl(): string
    {
        return (string) self::get('app_register_url', Config::APP_REGISTER_URL);
    }

    public static function ctaLabel(): string
    {
        return (string) self::get('cta_label', 'Prova gratis');
    }

    public static function companyLine(): string
    {
        return (string) self::get('company_line', 'Feesbee — Bee Bee s.r.l. · P.IVA 11800570969');
    }

    public static function footerClaim(): string
    {
        return (string) self::get(
            'footer_claim',
            'La fatturazione elettronica semplice per professionisti, forfettari e PMI.',
        );
    }
}
