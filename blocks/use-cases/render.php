<?php

/**
 * Blocco feesbee/use-cases: passa i campi ACF alla sezione template-parts/sections/use-cases.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('use-cases', BlockData::args($is_preview));
