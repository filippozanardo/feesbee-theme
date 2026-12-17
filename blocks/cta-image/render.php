<?php

/**
 * Blocco feesbee/cta-image: passa i campi ACF alla sezione template-parts/sections/cta-image.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('cta-image', BlockData::args($is_preview));
