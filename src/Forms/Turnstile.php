<?php

declare(strict_types=1);

namespace Feesbee\Forms;

use Feesbee\Support\Settings;

/**
 * Cloudflare Turnstile sui moduli dei blocchi.
 *
 * Chiavi da Feesbee → Impostazioni → Moduli, oppure dalle costanti FEESBEE_TURNSTILE_SITE_KEY e
 * FEESBEE_TURNSTILE_SECRET_KEY in wp-config.php (hanno la precedenza). Senza chiave del sito il widget
 * non compare; senza chiave segreta il server non verifica e resta solo il campo esca.
 */
final class Turnstile
{
    public const string FIELD = 'cf-turnstile-response';
    private const string VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    public static function siteKey(): string
    {
        return self::key('FEESBEE_TURNSTILE_SITE_KEY', 'turnstile_site_key');
    }

    public static function secretKey(): string
    {
        return self::key('FEESBEE_TURNSTILE_SECRET_KEY', 'turnstile_secret_key');
    }

    /**
     * Contenitore del widget, da mettere prima del pulsante di invio. Vuoto se manca la chiave del sito.
     */
    public static function widget(string $class = ''): string
    {
        $siteKey = self::siteKey();
        if ($siteKey === '') {
            return '';
        }

        $box = '<div class="' . esc_attr(trim('w-full min-h-[65px] ' . $class)) . '" data-turnstile data-sitekey="'
            . esc_attr($siteKey) . '"></div>';
        $noscript = __('Per inviare il modulo attiva JavaScript: serve alla verifica anti-spam.', 'feesbee');

        return $box . '<noscript><p class="w-full text-sm text-muted">' . esc_html($noscript) . '</p></noscript>';
    }

    /**
     * Verifica il token inviato col modulo. True se la verifica non è configurata.
     */
    public static function verify(string $token, string $ip = ''): bool
    {
        $secret = self::secretKey();
        if ($secret === '') {
            return true;
        }
        if ($token === '') {
            return false;
        }

        $body = ['secret' => $secret, 'response' => $token];
        if ($ip !== '') {
            $body['remoteip'] = $ip;
        }
        $response = wp_remote_post(self::VERIFY_URL, ['timeout' => 10, 'body' => $body]);
        if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
            return false;
        }
        $result = json_decode(wp_remote_retrieve_body($response), true);

        return is_array($result) && ($result['success'] ?? false) === true;
    }

    private static function key(string $constant, string $option): string
    {
        if (defined($constant)) {
            $value = constant($constant);
            if (is_string($value) && $value !== '') {
                return trim($value);
            }
        }

        return trim((string) Settings::get($option, ''));
    }
}
