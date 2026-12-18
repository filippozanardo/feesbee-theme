<?php

/**
 * Sezione event-card — webinar o evento con data, ora e iscrizione.
 *
 * @var array<string, mixed> $args  date (Ymd), time, badge, title, text, cta
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'date' => '',
    'time' => '[ore 18:00]',
    'badge' => 'Webinar gratuito',
    'title' => '[Titolo del webinar]',
    'text' => '[Di cosa si parla, in una riga.]',
    'cta' => null,
], $args);
$ts = $p['date'] !== '' ? (strtotime((string) $p['date']) ?: 0) : 0;
$month = $ts > 0 ? wp_date('F', $ts) : '[Mese]';
$day = $ts > 0 ? wp_date('j', $ts) : '[12]';
?>
<section class="mx-auto max-w-5xl px-6 py-16">
    <div class="grid overflow-hidden rounded-[24px] border border-line bg-white md:grid-cols-[180px_1fr]">
        <div class="flex flex-col items-center justify-center bg-ink p-6 text-paper">
            <p class="text-sm text-muted-dark"><?= esc_html(ucfirst((string) $month)) ?></p><p class="text-5xl font-extrabold text-honey-400"><?= esc_html((string) $day) ?></p>
            <p class="text-sm text-muted-dark"><?= esc_html((string) $p['time']) ?></p>
        </div>
        <div class="p-6 md:p-8"><?php if ($p['badge'] !== '') : ?><span class="pill bg-honey-100 text-honey-800"><?= esc_html((string) $p['badge']) ?></span><?php endif; ?><h2 class="mt-3 text-2xl font-bold"><?= View::headline((string) $p['title']) ?></h2><p class="mt-2 text-stone-text"><?= esc_html((string) $p['text']) ?></p><?= View::button($p['cta'], 'btn-dark mt-6', 'Iscriviti', '#') ?></div>
    </div>
</section>
