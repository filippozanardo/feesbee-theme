<?php

/**
 * Blocco feesbee/stats: passa i campi ACF alla sezione template-parts/sections/stats.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('stats', BlockData::args($is_preview));
