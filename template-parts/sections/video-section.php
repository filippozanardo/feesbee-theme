<?php

/**
 * Sezione video-section — video grande con capitoli cliccabili. Per tutorial o una demo lunga.
 *
 * @var array<string, mixed> $args  title, video_url, poster (id), chapters (list<array{title, time}>: time = mm:ss)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Guarda Feesbee in 3 minuti',
    'video_url' => 'https://feesbee.com/wp-content/uploads/2026/03/demo.mp4',
    'poster' => 0,
    'chapters' => [
        ['title' => 'Panoramica', 'time' => '0:00'],
        ['title' => 'Creare una fattura', 'time' => '[0:30]'],
        ['title' => 'Fatture passive', 'time' => '[1:30]'],
        ['title' => 'Previsione imposte', 'time' => '[2:20]'],
    ],
], $args);
$poster = (int) $p['poster'] > 0 ? (string) wp_get_attachment_image_url((int) $p['poster'], 'full') : 'https://feesbee.com/wp-content/uploads/2026/04/hero-image.png';
$seconds = static function (string $time): int {
    $parts = array_map('intval', explode(':', trim($time, '[] ')));

    return count($parts) === 2 ? $parts[0] * 60 + $parts[1] : $parts[0];
};
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <h2 class="text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <div class="mt-10 grid gap-6 lg:grid-cols-[1.6fr_1fr]">
        <div class="overflow-hidden rounded-[22px] bg-ink">
            <video class="aspect-video w-full" controls preload="none" poster="<?= esc_url($poster) ?>" data-chapter-video>
                <source src="<?= esc_url((string) $p['video_url']) ?>" type="video/mp4">
            </video>
        </div>
        <ol class="space-y-2" aria-label="<?= esc_attr__('Capitoli', 'feesbee') ?>">
            <?php foreach ((array) $p['chapters'] as $chapter) :
                $time = (string) ($chapter['time'] ?? '0:00');
                ?>
                <li><button type="button" class="flex w-full items-center justify-between gap-4 rounded-xl border border-line bg-white p-4 text-left hover:border-ink" data-chapter="<?= $seconds($time) ?>"><span class="font-semibold"><?= esc_html((string) ($chapter['title'] ?? '')) ?></span><span class="text-sm text-muted"><?= esc_html($time) ?></span></button></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
