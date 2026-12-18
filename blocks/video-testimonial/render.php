<?php

/**
 * Blocco feesbee/video-testimonial: passa i campi ACF alla sezione template-parts/sections/video-testimonial.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('video-testimonial', BlockData::args($is_preview));
