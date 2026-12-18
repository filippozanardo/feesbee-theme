<?php

declare(strict_types=1);

namespace Feesbee\Support;

use Feesbee\Setup\Images;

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
        Images::enter($name);
        get_template_part('template-parts/sections/' . sanitize_key($name), null, $args);
        Images::leave();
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
    public static function headline(string $text, bool $dark = false, int $limit = 1): string
    {
        $class = $dark ? 'hl hl-dark' : 'hl';
        $html = esc_html($text);

        return (string) preg_replace('/\*(.+?)\*/u', '<mark class="' . $class . '">$1</mark>', $html, $limit);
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

    /**
     * Elenco da un campo: textarea (una voce per riga), lista di stringhe o righe di repeater.
     *
     * @return list<string>
     */
    public static function lines(mixed $value): array
    {
        if (is_string($value)) {
            $value = preg_split('/\R/', $value) ?: [];
        }
        $lines = [];
        foreach ((array) $value as $item) {
            $item = is_array($item) ? (string) reset($item) : (string) $item;
            if (trim($item) !== '') {
                $lines[] = trim($item);
            }
        }

        return $lines;
    }

    /**
     * Immagine dalla libreria Media, oppure il riquadro segnaposto della libreria con il testo indicato.
     *
     * @param array<string, string> $attrs attributi extra dell'<img>
     */
    public static function image(mixed $id, string $placeholder, string $boxClass = 'aspect-[4/3]', string $size = 'large', array $attrs = []): string
    {
        $id = (int) $id;
        if ($id > 0) {
            $html = wp_get_attachment_image($id, $size, false, ['class' => 'size-full object-cover'] + $attrs);
            if ($html !== '') {
                return '<figure class="overflow-hidden ' . esc_attr($boxClass) . '">' . $html . '</figure>';
            }
        }

        return '<div class="flex items-center justify-center bg-sand p-8 text-center text-muted ' . esc_attr($boxClass) . '">' . esc_html($placeholder) . '</div>';
    }

    /**
     * Pulsante/link da un campo link ACF, con titolo e URL di riserva. Stringa vuota se senza titolo.
     */
    public static function button(mixed $link, string $class, string $fallbackTitle = '', string $fallbackUrl = '', string $extra = ''): string
    {
        $link = self::link($link) ?? ($fallbackTitle !== '' ? ['url' => $fallbackUrl, 'title' => $fallbackTitle, 'target' => ''] : null);
        if ($link === null || $link['title'] === '') {
            return '';
        }

        return '<a href="' . esc_url($link['url']) . '" class="' . esc_attr($class) . '"' . self::linkAttrs($link) . $extra . '>' . esc_html($link['title']) . '</a>';
    }

    /** Spunta della libreria (svg) per gli elenchi. */
    public static function check(string $class = 'mt-1 size-5 shrink-0 text-honey-700'): string
    {
        return '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>';
    }

    /** Testo con paragrafi: una riga vuota separa i paragrafi. */
    public static function paragraphs(string $text, string $class): string
    {
        $html = '';
        foreach (preg_split('/\R{2,}/', trim($text)) ?: [] as $paragraph) {
            if (trim($paragraph) !== '') {
                $html .= '<p class="' . esc_attr($class) . '">' . nl2br(esc_html(trim($paragraph))) . '</p>';
            }
        }

        return $html;
    }
}
