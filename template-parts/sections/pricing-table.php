<?php

/**
 * Sezione pricing-table — tabella di confronto dei piani, scorrevole su telefono.
 * Intestazioni = nomi dei piani di Feesbee → Piani e prezzi; la colonna evidenziata è il piano "in evidenza".
 *
 * @var array<string, mixed> $args  title, rows (list<array{feature, plan1, plan2, plan3}>), note
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'Confronta i piani',
    'rows' => [
        ['feature' => 'Fatture incluse', 'plan1' => '130', 'plan2' => '260', 'plan3' => '800'],
        ['feature' => 'Preventivi, ordini, proforma, DDT', 'plan1' => '✓', 'plan2' => '✓', 'plan3' => '✓'],
        ['feature' => 'Clienti, fornitori, catalogo', 'plan1' => '✓', 'plan2' => '✓', 'plan3' => '✓'],
        ['feature' => 'Report e simulazione imposte', 'plan1' => '✓', 'plan2' => '✓', 'plan3' => '✓'],
        ['feature' => 'Personalizzazione documenti', 'plan1' => '✓', 'plan2' => '✓', 'plan3' => '✓'],
        ['feature' => '[Funzione da differenziare]', 'plan1' => '—', 'plan2' => '✓', 'plan3' => '✓'],
    ],
    'note' => 'Prezzi IVA esclusa. Visure e bilanci si pagano a consumo con il wallet.',
], $args);
$plans = Settings::get('plans', []);
$names = ['Basic', 'Premium', 'Advanced'];
$featured = 1;
if (is_array($plans) && $plans !== []) {
    foreach (array_slice(array_values($plans), 0, 3) as $i => $plan) {
        $names[$i] = (string) ($plan['name'] ?? $names[$i]);
        if (!empty($plan['highlighted'])) {
            $featured = $i;
        }
    }
}
$cell = static fn (int $i, string $extra = ''): string => trim(($i === $featured ? 'bg-honey-50 ' : '') . $extra);
?>
<section class="mx-auto max-w-5xl px-6 py-24">
    <h2 class="text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title']) ?></h2>
    <div class="mt-8 overflow-x-auto rounded-2xl border border-line bg-white">
        <table class="w-full min-w-[560px] text-left">
            <thead><tr class="border-b border-line"><th scope="col" class="p-4 font-semibold"><?php esc_html_e('Cosa include', 'feesbee'); ?></th>
                <?php foreach ($names as $i => $name) : ?><th scope="col" class="<?= esc_attr($i === $featured ? 'border-b-4 border-honey-500 bg-honey-50 p-4 text-center font-bold' : 'p-4 text-center font-bold') ?>"><?= esc_html($name) ?></th><?php endforeach; ?>
            </tr></thead>
            <tbody class="[&_td]:p-4 [&_td]:text-center [&_th]:p-4 [&_th]:font-medium [&_tr]:border-b [&_tr]:border-sand-2">
                <?php foreach (array_values((array) $p['rows']) as $r => $row) : ?>
                    <tr><th scope="row"><?= esc_html((string) ($row['feature'] ?? '')) ?></th>
                        <?php foreach ([1, 2, 3] as $n) :
                            $value = (string) ($row['plan' . $n] ?? '');
                            ?>
                            <td class="<?= esc_attr($cell($n - 1, $r === 0 ? 'font-semibold' : ($value === '—' ? 'text-muted' : ''))) ?>"><?= esc_html($value) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($p['note'] !== '') : ?><p class="mt-4 text-sm text-muted"><?= esc_html((string) $p['note']) ?></p><?php endif; ?>
</section>
