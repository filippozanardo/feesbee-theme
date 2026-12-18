<?php

/**
 * Blocco feesbee/feature-spotlight: passa i campi ACF alla sezione template-parts/sections/feature-spotlight.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('feature-spotlight', BlockData::args($is_preview));
