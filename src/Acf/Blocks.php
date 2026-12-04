<?php

declare(strict_types=1);

namespace Feesbee\Acf;

use Feesbee\Config;
use Feesbee\Contracts\Service;

/**
 * Registra automaticamente ogni blocco in blocks/<nome>/block.json (ACF Blocks v3).
 *
 * Un blocco = una sezione della libreria Feesbee:
 *   blocks/<nome>/block.json   metadati (titolo, icona, "acf": { "renderTemplate": "render.php" })
 *   blocks/<nome>/render.php   legge i campi ACF e chiama la sezione in template-parts/sections/<nome>.php
 *   acf-json/group_block_<nome>.json   i campi del blocco
 */
final class Blocks implements Service
{
    public function register(): void
    {
        add_action('init', $this->registerBlocks(...), 5);
    }

    private function registerBlocks(): void
    {
        if (!function_exists('acf_register_block_type')) {
            return;
        }

        foreach (glob(Config::path('blocks/*/block.json')) ?: [] as $file) {
            register_block_type(dirname($file));
        }
    }
}
