<?php

/**
 * Blocco feesbee/data-table: passa i campi ACF alla sezione template-parts/sections/data-table.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('data-table', BlockData::args($is_preview));
