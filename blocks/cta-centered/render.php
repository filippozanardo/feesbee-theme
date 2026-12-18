<?php

/**
 * Blocco feesbee/cta-centered: passa i campi ACF alla sezione template-parts/sections/cta-centered.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('cta-centered', BlockData::args($is_preview));
