<?php

/**
 * Blocco feesbee/comparison-cards: passa i campi ACF alla sezione template-parts/sections/comparison-cards.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('comparison-cards', BlockData::args($is_preview));
