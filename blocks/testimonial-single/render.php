<?php

/**
 * Blocco feesbee/testimonial-single: passa i campi ACF alla sezione template-parts/sections/testimonial-single.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('testimonial-single', BlockData::args($is_preview));
