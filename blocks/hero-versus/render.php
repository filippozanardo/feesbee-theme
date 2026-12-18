<?php

/**
 * Blocco feesbee/hero-versus: passa i campi ACF alla sezione template-parts/sections/hero-versus.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('hero-versus', BlockData::args($is_preview));
