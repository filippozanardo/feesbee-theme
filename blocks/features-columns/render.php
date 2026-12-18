<?php

/**
 * Blocco feesbee/features-columns: passa i campi ACF alla sezione template-parts/sections/features-columns.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('features-columns', BlockData::args($is_preview));
