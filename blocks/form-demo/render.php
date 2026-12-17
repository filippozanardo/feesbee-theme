<?php

/**
 * Blocco feesbee/form-demo: passa i campi ACF alla sezione template-parts/sections/form-demo.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('form-demo', BlockData::args($is_preview));
