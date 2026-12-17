<?php

/**
 * Blocco feesbee/hero-audience: passa i campi ACF alla sezione template-parts/sections/hero-audience.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('hero-audience', BlockData::args($is_preview));
