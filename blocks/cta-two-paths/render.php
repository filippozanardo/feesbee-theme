<?php

/**
 * Blocco feesbee/cta-two-paths: passa i campi ACF alla sezione template-parts/sections/cta-two-paths.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('cta-two-paths', BlockData::args($is_preview));
