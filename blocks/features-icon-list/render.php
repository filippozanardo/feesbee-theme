<?php

/**
 * Blocco feesbee/features-icon-list: passa i campi ACF alla sezione template-parts/sections/features-icon-list.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('features-icon-list', BlockData::args($is_preview));
