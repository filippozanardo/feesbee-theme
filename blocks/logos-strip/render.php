<?php

/**
 * Blocco feesbee/logos-strip: passa i campi ACF alla sezione template-parts/sections/logos-strip.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('logos-strip', BlockData::args($is_preview));
