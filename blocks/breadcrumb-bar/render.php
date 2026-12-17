<?php

/**
 * Blocco feesbee/breadcrumb-bar: passa i campi ACF alla sezione template-parts/sections/breadcrumb-bar.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('breadcrumb-bar', BlockData::args($is_preview));
