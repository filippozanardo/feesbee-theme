<?php

declare(strict_types=1);

namespace Feesbee\PostTypes;

/**
 * Voci del glossario della fatturazione elettronica: una pagina per voce (SEO).
 * Archivio: /glossario/ (sezione glossary con indice alfabetico).
 */
final class Glossario extends PostType
{
    public const string NAME = 'glossario';
    public const string SLUG = 'glossario';
    public const string SINGULAR = 'Voce';
    public const string PLURAL = 'Glossario';
    public const string GENDER = 'f';
    public const string ICON = 'dashicons-book-alt';

    protected function args(): array
    {
        return [
            'labels' => ['all_items' => 'Tutte le voci', 'search_items' => 'Cerca voci'],
        ];
    }
}
