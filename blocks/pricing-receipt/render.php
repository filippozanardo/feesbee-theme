<?php

/**
 * Blocco feesbee/pricing-receipt: passa i campi ACF alla sezione template-parts/sections/pricing-receipt.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('pricing-receipt', BlockData::args($is_preview));
