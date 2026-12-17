<?php

/**
 * Blocco feesbee/cta-sticky-bar: passa i campi ACF alla sezione template-parts/sections/cta-sticky-bar.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('cta-sticky-bar', BlockData::args($is_preview));
