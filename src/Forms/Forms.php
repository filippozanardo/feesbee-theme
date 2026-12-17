<?php

declare(strict_types=1);

namespace Feesbee\Forms;

use Feesbee\Contracts\Service;
use Feesbee\Support\Settings;

/**
 * Invio dei moduli dei blocchi (contatti, demo, newsletter, migrazione…) via email.
 *
 * Ogni modulo invia ad admin-post.php con action=feesbee_form: si controllano nonce e campo esca,
 * se configurato si verifica Cloudflare Turnstile (vedi Turnstile), poi i campi arrivano in una mail
 * all'indirizzo di Feesbee → Impostazioni → Moduli (o all'email dell'amministratore) e si torna alla pagina con ?modulo=inviato (o errore) e l'ancora del modulo.
 */
final class Forms implements Service
{
    public const string ACTION = 'feesbee_form';
    private const string HONEYPOT = 'sito_web';
    private const array RESERVED = ['action', '_wpnonce', '_wp_http_referer', 'form', 'redirect', self::HONEYPOT, Turnstile::FIELD];

    public function register(): void
    {
        add_action('admin_post_' . self::ACTION, $this->handle(...));
        add_action('admin_post_nopriv_' . self::ACTION, $this->handle(...));
    }

    /**
     * Campi nascosti da mettere dentro ogni <form> dei blocchi.
     */
    public static function hidden(string $form, string $anchor): string
    {
        $redirect = remove_query_arg(['modulo', 'da'], (string) wp_unslash($_SERVER['REQUEST_URI'] ?? '/')) . '#' . $anchor;

        return '<input type="hidden" name="action" value="' . esc_attr(self::ACTION) . '">'
            . '<input type="hidden" name="form" value="' . esc_attr($form) . '">'
            . '<input type="hidden" name="redirect" value="' . esc_attr($redirect) . '">'
            . wp_nonce_field(self::ACTION, '_wpnonce', false, false)
            . '<div class="hidden" aria-hidden="true"><label>Lascia vuoto <input type="text" name="' . self::HONEYPOT . '" tabindex="-1" autocomplete="off"></label></div>';
    }

    /**
     * Widget Cloudflare Turnstile, da mettere subito prima del pulsante di invio ('' se non configurato).
     */
    public static function captcha(string $class = ''): string
    {
        return Turnstile::widget($class);
    }

    public static function action(): string
    {
        return admin_url('admin-post.php');
    }

    /** Esito dell'ultimo invio di questo modulo (per ancora), letto dall'URL: inviato | errore | ''. */
    public static function status(string $anchor): string
    {
        $status = isset($_GET['modulo']) ? sanitize_key(wp_unslash((string) $_GET['modulo'])) : '';
        $form = isset($_GET['da']) ? sanitize_key(wp_unslash((string) $_GET['da'])) : '';

        return $form === sanitize_key($anchor) && in_array($status, ['inviato', 'errore'], true) ? $status : '';
    }

    /**
     * Messaggio di esito da mettere in fondo al modulo.
     */
    public static function notice(string $anchor, string $ok, string $class = ''): string
    {
        $status = self::status($anchor);
        if ($status === '') {
            return '';
        }
        $text = $status === 'inviato' ? $ok : __('Invio non riuscito. Riprova o scrivici via email.', 'feesbee');
        $color = $status === 'inviato' ? 'bg-ok-bg text-ok-fg' : 'bg-err-bg text-err-fg';

        return '<p role="status" tabindex="-1" class="w-full rounded-xl px-4 py-3 text-sm font-semibold ' . $color . ' ' . esc_attr($class) . '">' . esc_html($text) . '</p>';
    }

    private function handle(): void
    {
        $redirect = wp_validate_redirect(
            esc_url_raw(wp_unslash((string) ($_POST['redirect'] ?? ''))),
            home_url('/'),
        );
        $anchor = (string) (parse_url($redirect, PHP_URL_FRAGMENT) ?? '');
        $base = strtok($redirect, '#') ?: home_url('/');
        $back = static fn (string $status): string => add_query_arg(['modulo' => $status, 'da' => sanitize_key($anchor)], $base) . ($anchor !== '' ? '#' . $anchor : '');

        $nonce = (string) wp_unslash($_POST['_wpnonce'] ?? '');
        if (!wp_verify_nonce($nonce, self::ACTION)) {
            wp_safe_redirect($back('errore'));
            exit;
        }
        // Campo esca compilato: è un bot. Si finge un invio riuscito.
        if (trim((string) wp_unslash($_POST[self::HONEYPOT] ?? '')) !== '') {
            wp_safe_redirect($back('inviato'));
            exit;
        }

        // Cloudflare Turnstile, solo se c'è la chiave segreta: token mancante, non valido o errore di rete = errore.
        $token = sanitize_text_field(wp_unslash((string) ($_POST[Turnstile::FIELD] ?? '')));
        $ip = sanitize_text_field(wp_unslash((string) ($_SERVER['REMOTE_ADDR'] ?? '')));
        if (!Turnstile::verify($token, $ip)) {
            wp_safe_redirect($back('errore'));
            exit;
        }

        $form = sanitize_text_field(wp_unslash((string) ($_POST['form'] ?? 'contatti')));
        $lines = [];
        $replyTo = '';
        foreach ($_POST as $name => $value) {
            if (in_array($name, self::RESERVED, true)) {
                continue;
            }
            $value = is_array($value)
                ? implode(', ', array_map('sanitize_text_field', wp_unslash($value)))
                : sanitize_textarea_field(wp_unslash((string) $value));
            if ($value === '') {
                continue;
            }
            if ($replyTo === '' && is_email($value)) {
                $replyTo = $value;
            }
            $lines[] = ucfirst(str_replace(['_', '-'], ' ', (string) $name)) . ': ' . $value;
        }

        $to = (string) Settings::get('form_email', get_option('admin_email'));
        $subject = sprintf('[%s] Nuovo invio: %s', wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES), $form);
        $body = implode("\n", $lines) . "\n\n— " . $base;
        $headers = $replyTo !== '' ? ['Reply-To: ' . $replyTo] : [];

        $sent = $lines !== [] && wp_mail($to, $subject, $body, $headers);
        wp_safe_redirect($back($sent ? 'inviato' : 'errore'));
        exit;
    }
}
