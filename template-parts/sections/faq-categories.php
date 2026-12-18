<?php

/**
 * Sezione faq-categories — FAQ con categorie laterali e filtro istantaneo (anche da hero-search).
 * Le domande arrivano dal CPT "faq" raggruppate per categoria; senza FAQ pubblicate mostra quelle della libreria.
 *
 * @var array<string, mixed> $args  placeholder, empty_text, empty_link
 */

declare(strict_types=1);

use Feesbee\PostTypes\Faq;
use Feesbee\Support\View;
use Feesbee\Taxonomies\FaqCategoria;

$p = View::props([
    'placeholder' => 'Filtra le domande…',
    'empty_text' => 'Nessuna domanda trovata.',
    'empty_link' => null,
], $args);

$groups = [];
$terms = get_terms(['taxonomy' => FaqCategoria::NAME, 'hide_empty' => true]);
foreach (is_array($terms) ? $terms : [] as $term) {
    $items = [];
    foreach (Faq::posts($term->term_id) as $faq) {
        $items[] = ['q' => get_the_title($faq), 'a' => (string) apply_filters('the_content', $faq->post_content)];
    }
    if ($items !== []) {
        $groups[] = ['id' => 'faq-' . $term->slug, 'title' => $term->name, 'items' => $items];
    }
}
if ($groups === []) {
    $groups = [
        ['id' => 'faq-prova', 'title' => 'Prova e abbonamento', 'items' => [
            ['q' => 'Quanto dura la prova gratuita?', 'a' => '<p>30 giorni, con accesso a tutti i servizi.</p>'],
            ['q' => 'Dopo la prova sono vincolato?', 'a' => '<p>No. Se non rinnovi non puoi più usare i servizi, ma non perdi i documenti caricati.</p>'],
            ['q' => 'Posso cambiare piano?', 'a' => '<p>[Da confermare.]</p>'],
        ]],
        ['id' => 'faq-uso', 'title' => 'Uso della piattaforma', 'items' => [
            ['q' => 'Devo installare qualcosa?', 'a' => '<p>No, ti basta un browser.</p>'],
            ['q' => 'Serve una firma digitale?', 'a' => "<p>No, basta l'iscrizione.</p>"],
        ]],
        ['id' => 'faq-fe', 'title' => 'Fatturazione elettronica', 'items' => [
            ['q' => 'Le fatture arrivano davvero allo SDI?', 'a' => '<p>Sì, tramite un intermediario accreditato, con notifiche e ricevuta di consegna.</p>'],
            ['q' => 'Va bene se sono forfettario?', 'a' => '<p>Sì: documenti e previsione imposte supportano forfettario, ordinario e società di capitali.</p>'],
        ]],
    ];
}
$filter = wp_unique_id('faq-filter-');
$empty = View::link($p['empty_link'], 'Scrivici') ?? ['url' => home_url('/contatti/'), 'title' => 'Scrivici', 'target' => ''];
?>
<section class="mx-auto max-w-7xl px-6 py-16">
    <div class="grid gap-12 lg:grid-cols-[240px_1fr]">
        <nav aria-label="<?php esc_attr_e('Categorie', 'feesbee'); ?>" class="lg:sticky lg:top-28 lg:self-start">
            <label for="<?= esc_attr($filter) ?>" class="sr-only"><?php esc_html_e('Filtra le domande', 'feesbee'); ?></label>
            <input id="<?= esc_attr($filter) ?>" type="search" placeholder="<?= esc_attr((string) $p['placeholder']) ?>" class="mb-4 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base" data-faq-search>
            <ul class="flex flex-wrap gap-2 lg:flex-col">
                <?php foreach ($groups as $group) : ?><li><a href="#<?= esc_attr($group['id']) ?>" class="block rounded-xl border border-line px-4 py-2.5 font-semibold hover:border-ink"><?= esc_html($group['title']) ?></a></li><?php endforeach; ?>
            </ul>
        </nav>
        <div class="space-y-14" data-faq-list>
            <?php foreach ($groups as $group) : ?>
                <section id="<?= esc_attr($group['id']) ?>" class="scroll-mt-28" data-faq-group>
                    <h2 class="text-2xl font-bold"><?= esc_html($group['title']) ?></h2>
                    <div class="mt-4 divide-y divide-line border-y border-line">
                        <?php foreach ($group['items'] as $item) : ?>
                            <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold"><?= esc_html($item['q']) ?><span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><div class="mt-3 leading-relaxed text-stone-text [&_a]:font-semibold [&_a]:text-ink [&_a]:underline"><?= wp_kses_post($item['a']) ?></div></details>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
            <p hidden class="rounded-xl bg-sand p-6 text-stone-text" data-faq-empty><?= esc_html((string) $p['empty_text']) ?> <a href="<?= esc_url($empty['url']) ?>"<?= View::linkAttrs($empty) ?> class="font-semibold text-ink underline"><?= esc_html($empty['title']) ?></a>.</p>
        </div>
    </div>
</section>
