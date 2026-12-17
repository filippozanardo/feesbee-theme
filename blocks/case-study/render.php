<?php

/**
 * Blocco feesbee/case-study: passa i campi ACF alla sezione template-parts/sections/case-study.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('case-study', BlockData::args($is_preview));
