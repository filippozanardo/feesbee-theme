<?php

/**
 * Blocco feesbee/thank-you: passa i campi ACF alla sezione template-parts/sections/thank-you.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('thank-you', BlockData::args($is_preview));
