<?php

/**
 * Blocco feesbee/problem-solution: passa i campi ACF alla sezione template-parts/sections/problem-solution.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('problem-solution', BlockData::args($is_preview));
