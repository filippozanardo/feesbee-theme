<?php

/**
 * Blocco feesbee/help-categories: passa i campi ACF alla sezione template-parts/sections/help-categories.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('help-categories', BlockData::args($is_preview));
