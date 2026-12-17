<?php

/**
 * Blocco feesbee/early-adopter: passa i campi ACF alla sezione template-parts/sections/early-adopter.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('early-adopter', BlockData::args($is_preview));
