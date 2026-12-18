<?php

/**
 * Blocco feesbee/steps-vertical: passa i campi ACF alla sezione template-parts/sections/steps-vertical.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('steps-vertical', BlockData::args($is_preview));
