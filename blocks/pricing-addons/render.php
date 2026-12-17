<?php

/**
 * Blocco feesbee/pricing-addons: passa i campi ACF alla sezione template-parts/sections/pricing-addons.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('pricing-addons', BlockData::args($is_preview));
