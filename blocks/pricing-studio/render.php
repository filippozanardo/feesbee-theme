<?php

/**
 * Blocco feesbee/pricing-studio: passa i campi ACF alla sezione template-parts/sections/pricing-studio.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('pricing-studio', BlockData::args($is_preview));
