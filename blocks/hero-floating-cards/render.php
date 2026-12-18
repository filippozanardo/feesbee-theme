<?php

/**
 * Blocco feesbee/hero-floating-cards: passa i campi ACF alla sezione template-parts/sections/hero-floating-cards.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('hero-floating-cards', BlockData::args($is_preview));
