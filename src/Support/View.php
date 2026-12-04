<?php

declare(strict_types=1);

namespace Feesbee\Support;

/**
 * Helper per i template.
 *
 * View::section('cta-band', ['title' => '…']) carica template-parts/sections/cta-band.php
 * passando i dati in $args (unite ai default della sezione).
 */
final class View
{
    /**
     * @param array<string, mixed> $args
     */
    public static function section(string $name, array $args = []): void
    {
        get_template_part('template-parts/sections/' . sanitize_key($name), null, $args);
    }

    /**
     * @param array<string, mixed> $args
     */
    public static function component(string $name, array $args = []): void
    {
        get_template_part('template-parts/components/' . sanitize_key($name), null, $args);
    }

    /**
     * Unisce gli argomenti passati alla sezione con i suoi default.
     *
     * @param array<string, mixed> $defaults
     * @param mixed $args
     * @return array<string, mixed>
     */
    public static function props(array $defaults, mixed $args): array
    {
        return array_replace($defaults, is_array($args) ? array_filter($args, static fn ($v): bool => $v !== null) : []);
    }

    /**
     * Testo dei titoli con evidenziatore: *parole* → <mark class="hl">parole</mark>.
     * Regola della libreria: massimo un evidenziatore per titolo.
     */
    public static function headline(string $text, bool $dark = false): string
    {
        $class = $dark ? 'hl hl-dark' : 'hl';
        $html = esc_html($text);

        return (string) preg_replace('/\*(.+?)\*/u', '<mark class="' . $class . '">$1</mark>', $html, 1);
    }

    /**
     * Normalizza un campo link ACF (array url/title/target) o una stringa URL.
     *
     * @return array{url: string, title: string, target: string}|null
     */
    public static function link(mixed $link, string $fallbackTitle = ''): ?array
    {
        if (is_string($link) && $link !== '') {
            return ['url' => $link, 'title' => $fallbackTitle, 'target' => ''];
        }
        if (is_array($link) && !empty($link['url'])) {
            return [
                'url' => (string) $link['url'],
                'title' => (string) ($link['title'] ?? $fallbackTitle),
                'target' => (string) ($link['target'] ?? ''),
            ];
        }

        return null;
    }

    /**
     * Attributi target/rel di un link normalizzato.
     *
     * @param array{url: string, title: string, target: string} $link
     */
    public static function linkAttrs(array $link): string
    {
        return $link['target'] === '_blank' ? ' target="_blank" rel="noopener"' : '';
    }
}
