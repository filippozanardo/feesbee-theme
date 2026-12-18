<?php

/**
 * Blocco feesbee/lead-magnet: passa i campi ACF alla sezione template-parts/sections/lead-magnet.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('lead-magnet', BlockData::args($is_preview));
