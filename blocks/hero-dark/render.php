<?php

/**
 * Blocco feesbee/hero-dark: passa i campi ACF alla sezione template-parts/sections/hero-dark.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('hero-dark', BlockData::args($is_preview));
