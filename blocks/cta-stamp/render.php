<?php

/**
 * Blocco feesbee/cta-stamp: passa i campi ACF alla sezione template-parts/sections/cta-stamp.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('cta-stamp', BlockData::args($is_preview));
