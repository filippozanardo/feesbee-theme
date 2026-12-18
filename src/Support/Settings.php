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

    /** Pulsante chiaro/scuro nell'header e nel menu mobile. Acceso di default, come nella libreria. */
    public static function darkModeToggle(): bool
    {
        if (!function_exists('get_field')) {
            return true;
        }
        $value = get_field('dark_mode_toggle', 'option');

        return $value === null || $value === '' ? true : (bool) $value;
    }

    /** Selettore di stile (normale / neobrutale leggero / pesante) in basso a sinistra. Acceso di default. */
    public static function styleSwitcher(): bool
    {
        if (!function_exists('get_field')) {
            return true;
        }
        $value = get_field('style_switcher', 'option');

        return $value === null || $value === '' ? true : (bool) $value;
    }

    /**
     * Stile grafico: classe su <html> ('' = normale, 'brut-light', 'brut-heavy').
     * Si combina con .dark del tema scuro.
     */
    public static function styleClass(): string
    {
        $style = (string) self::get('style', 'normal');

        return in_array($style, ['brut-light', 'brut-heavy'], true) ? $style : '';
    }

    /**
     * Piani di Feesbee → Piani e prezzi, con i piani della libreria come riserva.
     *
     * @return list<array<string, mixed>>
     */
    public static function plans(): array
    {
        $plans = self::get('plans', []);
        if (is_array($plans) && $plans !== []) {
            return array_values(array_filter($plans, 'is_array'));
        }

        return [
            ['name' => 'Basic', 'invoices' => '130 fatture', 'price_month' => 4.99, 'description' => 'Per freelance e professionisti', 'highlighted' => false],
            ['name' => 'Pro', 'invoices' => '260 fatture', 'price_month' => 12.99, 'description' => 'Report e previsione imposte', 'highlighted' => true],
            ['name' => 'Business', 'invoices' => '800 fatture', 'price_month' => 21.99, 'description' => 'Fino a 10 membri del team', 'highlighted' => false],
        ];
    }

    /** Prezzo in formato italiano, es. "4,99 €". */
    public static function price(mixed $value): string
    {
        return number_format((float) $value, 2, ',', '.') . ' €';
    }

    /** Stile del footer: 'default' o 'cta' (footer scuro con CTA). */
    public static function footerStyle(): string
    {
        return self::get('footer_style', 'default') === 'cta' ? 'cta' : 'default';
    }

    public static function footerClaim(): string
    {
        return (string) self::get(
            'footer_claim',
            'La fatturazione elettronica semplice per professionisti, forfettari e PMI.',
        );
    }
}
