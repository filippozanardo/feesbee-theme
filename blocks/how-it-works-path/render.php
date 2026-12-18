<?php

/**
 * Blocco feesbee/how-it-works-path: passa i campi ACF alla sezione template-parts/sections/how-it-works-path.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('how-it-works-path', BlockData::args($is_preview));
