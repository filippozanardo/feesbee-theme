<?php

/**
 * Blocco feesbee/team-grid: passa i campi ACF alla sezione template-parts/sections/team-grid.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('team-grid', BlockData::args($is_preview));
