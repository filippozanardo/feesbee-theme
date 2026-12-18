<?php

declare(strict_types=1);

namespace Feesbee\Acf;

/**
 * Dati di un blocco ACF pronti per la sua sezione (template-parts/sections/<nome>.php).
 *
 * I nomi dei campi del blocco coincidono con gli argomenti della sezione: i campi vuoti
 * vengono tolti, così la sezione usa i propri valori di default (i testi della libreria).
 * Gli interruttori spenti (false) restano: sono un valore valido.
 */
final class BlockData
{
    /**
     * @return array<string, mixed>
     */
    public static function args(bool $isPreview = false): array
    {
        $fields = function_exists('get_fields') ? (array) get_fields() : [];
        $args = self::clean($fields);
        $args['is_preview'] = $isPreview;

        return $args;
    }

    /**
     * @param array<array-key, mixed> $values
     * @return array<array-key, mixed>
     */
    private static function clean(array $values): array
    {
        $out = [];
        foreach ($values as $key => $value) {
            if (is_array($value)) {
                // Righe di un repeater: si tengono solo quelle con almeno un valore.
                if (array_is_list($value) && $value !== [] && is_array($value[0])) {
                    $rows = array_values(array_filter(
                        array_map(self::clean(...), $value),
                        static fn (array $row): bool => $row !== [],
                    ));
                    if ($rows !== []) {
                        $out[$key] = $rows;
                    }
                    continue;
                }
                if ($value !== []) {
                    $out[$key] = $value;
                }
                continue;
            }
            if ($value === '' || $value === null) {
                continue;
            }
            $out[$key] = $value;
        }

        return $out;
    }
}
