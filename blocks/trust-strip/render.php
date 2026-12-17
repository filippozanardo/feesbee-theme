<?php

/**
 * Blocco feesbee/trust-strip: passa i campi ACF alla sezione template-parts/sections/trust-strip.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('trust-strip', BlockData::args($is_preview));
