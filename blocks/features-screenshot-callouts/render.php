<?php

/**
 * Blocco feesbee/features-screenshot-callouts: passa i campi ACF alla sezione template-parts/sections/features-screenshot-callouts.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('features-screenshot-callouts', BlockData::args($is_preview));
