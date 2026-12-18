<?php

/**
 * Sezione cta-image — CTA con immagine affiancata, su fondo burro.
 *
 * @var array<string, mixed> $args  title, cta, image
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'Meno tempo sulle fatture, *più tempo per i clienti*.',
    'cta' => null,
    'image' => 0,
], $args);
?>
<section class="px-6 py-24">
    <div data-brut class="mx-auto grid max-w-7xl items-center overflow-hidden rounded-[28px] bg-honey-100 md:grid-cols-2">
        <div class="p-8 md:p-14">
            <h2 class="text-4xl leading-[1.05] font-extrabold"><?= View::headline((string) $p['title']) ?></h2>
            <?= View::button($p['cta'], 'btn-dark mt-8 h-14 px-8 text-[17px]', 'Inizia gratis', Settings::registerUrl()) ?>
        </div>
        <?= View::image($p['image'], '[Foto o illustrazione]', 'min-h-64 self-stretch h-full bg-white/50!') ?>
    </div>
</section>
