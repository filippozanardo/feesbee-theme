<?php

/**
 * Blocco feesbee/pricing-table: passa i campi ACF alla sezione template-parts/sections/pricing-table.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('pricing-table', BlockData::args($is_preview));
