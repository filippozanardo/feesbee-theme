<?php

/**
 * Blocco feesbee/features-cards-image: passa i campi ACF alla sezione template-parts/sections/features-cards-image.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('features-cards-image', BlockData::args($is_preview));
