<?php

/**
 * Blocco feesbee/values: passa i campi ACF alla sezione template-parts/sections/values.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('values', BlockData::args($is_preview));
