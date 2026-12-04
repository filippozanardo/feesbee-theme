<?php
/**
 * Simbolo del logo (l'ape), usato come icona e come filigrana nelle bande scure.
 *
 * @var array<string, mixed> $args  class: classi dell'svg
 */

declare(strict_types=1);

use Feesbee\Support\View;

$props = View::props(['class' => 'h-10 w-auto fill-honey-500'], $args ?? []);
?>
<svg class="<?= esc_attr($props['class']) ?>" viewBox="-2 -2 62 145" aria-hidden="true" focusable="false"><path d="M52,.29C46.13,8.71,6.58,65.66,3,71.72c-3.9,6.54-3.83,13.55-.55,22.07s26,46.89,27.89,46.81,14.47-36.68,17.94-45.42c3.57-9-1.25-19.49-3.3-23.07a.83.83,0,0,0-1.44,0C40.42,77.55,28.75,98.23,27.35,100s-5-5.16-5.81-7.47C19.6,86.85,19.79,84.48,21,82.1c3-6,24.71-36.18,33-48.32C61.09,23.31,55,5.2,53.17.43A.68.68,0,0,0,52,.29Z"/></svg>
