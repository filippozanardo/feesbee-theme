<?php

declare(strict_types=1);

namespace Feesbee\Setup;

use Feesbee\Contracts\Service;

/**
 * Piccoli irrigidimenti lato tema. Quelli "veri" (DISALLOW_FILE_EDIT, header HTTP, WAF)
 * vanno in wp-config.php o sul server.
 */
final class Security implements Service
{
    public function register(): void
    {
        add_filter('xmlrpc_enabled', '__return_false');
        add_filter('wp_headers', $this->headers(...));
        add_filter('rest_endpoints', $this->hideUserEndpoints(...));
        add_filter('the_generator', '__return_empty_string');
    }

    /**
     * @param array<string, string> $headers
     * @return array<string, string>
     */
    private function headers(array $headers): array
    {
        unset($headers['X-Pingback']);
        $headers['X-Content-Type-Options'] = 'nosniff';
        $headers['Referrer-Policy'] = 'strict-origin-when-cross-origin';

        return $headers;
    }

    /**
     * Nasconde l'elenco utenti dalla REST API ai visitatori non autenticati.
     *
     * @param array<string, mixed> $endpoints
     * @return array<string, mixed>
     */
    private function hideUserEndpoints(array $endpoints): array
    {
        if (!is_user_logged_in()) {
            unset($endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)']);
        }

        return $endpoints;
    }
}
