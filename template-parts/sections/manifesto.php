<?php

/**
 * Sezione manifesto — testo grande, editoriale, con due frasi evidenziate.
 *
 * @var array<string, mixed> $args  text (*parole* = evidenziatore, anche più di una)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'text' => 'La fattura elettronica non dovrebbe essere un lavoro. Dovrebbe partire, arrivare e *farsi dimenticare*. Feesbee esiste per questo: per toglierti il pensiero e *ridarti il tempo* per fare il tuo mestiere.',
], $args);
?>
<section class="mx-auto max-w-5xl px-6 py-24">
    <p class="text-3xl leading-snug font-semibold md:text-[44px] md:leading-[1.25]"><?= View::headline((string) $p['text'], limit: 2) ?></p>
</section>
