<?php

declare(strict_types=1);

namespace Feesbee\Assets;

use Feesbee\Config;

/**
 * Collega WordPress a Vite.
 *
 * - Sviluppo (`npm run dev`): esiste dist/hot con l'URL del dev server → asset serviti da Vite con HMR.
 * - Produzione (`npm run build`): legge dist/.vite/manifest.json e usa i file con hash.
 */
final class Vite
{
    private const string DIST = 'dist';

    /** @var array<string, array{file: string, css?: list<string>, imports?: list<string>, isEntry?: bool}>|null */
    private ?array $manifest = null;

    public function isHot(): bool
    {
        return is_file(Config::path(self::DIST . '/hot'));
    }

    public function devServerUrl(): string
    {
        $url = (string) file_get_contents(Config::path(self::DIST . '/hot'));

        return untrailingslashit(trim($url));
    }

    /**
     * URL di un entry (es. assets/js/app.js) o null se non è stato compilato.
     */
    public function url(string $entry): ?string
    {
        if ($this->isHot()) {
            return $this->devServerUrl() . '/' . ltrim($entry, '/');
        }

        $chunk = $this->manifest()[$entry] ?? null;

        return $chunk ? Config::uri(self::DIST . '/' . $chunk['file']) : null;
    }

    /**
     * URL di un file statico compilato (font, immagini) dal suo percorso sorgente, o null.
     * In sviluppo null: i file li serve Vite.
     */
    public function assetUrl(string $source): ?string
    {
        if ($this->isHot()) {
            return null;
        }

        $chunk = $this->manifest()[$source] ?? null;

        return $chunk ? Config::uri(self::DIST . '/' . $chunk['file']) : null;
    }

    /**
     * CSS importati da un entry JS (in produzione Vite li estrae in file separati).
     *
     * @return list<string>
     */
    public function cssFor(string $entry): array
    {
        if ($this->isHot()) {
            return [];
        }

        $css = $this->manifest()[$entry]['css'] ?? [];

        return array_map(static fn (string $file): string => Config::uri(self::DIST . '/' . $file), $css);
    }

    /**
     * @return array<string, array{file: string, css?: list<string>, imports?: list<string>, isEntry?: bool}>
     */
    private function manifest(): array
    {
        if ($this->manifest !== null) {
            return $this->manifest;
        }

        $path = Config::path(self::DIST . '/.vite/manifest.json');
        if (!is_readable($path)) {
            return $this->manifest = [];
        }

        try {
            $data = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            $data = [];
        }

        return $this->manifest = is_array($data) ? $data : [];
    }
}
