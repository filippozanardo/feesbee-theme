<?php

/**
 * Blocco feesbee/guarantee: passa i campi ACF alla sezione template-parts/sections/guarantee.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('guarantee', BlockData::args($is_preview));
