<?php

/**
 * Sezione careers — posizioni aperte, o solo la candidatura spontanea se non ce ne sono.
 *
 * @var array<string, mixed> $args  title, show_jobs, jobs (list<array{role, meta, link}>), empty_text, email
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Posizioni aperte',
    'show_jobs' => true,
    'jobs' => [['role' => '[Ruolo]', 'meta' => '[Remoto · Part-time]', 'link' => null]],
    'empty_text' => 'Nessuna posizione adatta? Scrivi a',
    'email' => '[email]',
], $args);
$email = (string) $p['email'];
?>
<section class="mx-auto max-w-5xl px-6 py-20">
    <h2 class="text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title']) ?></h2>
    <?php if ($p['show_jobs'] && (array) $p['jobs'] !== []) : ?>
        <ul class="mt-8 divide-y divide-line rounded-2xl border border-line bg-white">
            <?php foreach ((array) $p['jobs'] as $job) :
                $link = View::link($job['link'] ?? null) ?? ['url' => '#', 'title' => '', 'target' => ''];
                ?>
                <li><a href="<?= esc_url($link['url']) ?>"<?= View::linkAttrs($link) ?> class="flex flex-wrap items-center justify-between gap-4 p-6 hover:bg-sand"><span><span class="block text-lg font-bold"><?= esc_html((string) ($job['role'] ?? '')) ?></span><span class="text-sm text-muted"><?= esc_html((string) ($job['meta'] ?? '')) ?></span></span><span class="font-semibold"><?php esc_html_e('Candidati →', 'feesbee'); ?></span></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <p class="mt-6 text-stone-text"><?= esc_html((string) $p['empty_text']) ?> <a href="<?= esc_url('mailto:' . antispambot($email)) ?>" class="font-semibold text-ink underline"><?= esc_html(antispambot($email)) ?></a>.</p>
</section>
