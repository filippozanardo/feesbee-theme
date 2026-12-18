<?php

/**
 * Blocco feesbee/security: passa i campi ACF alla sezione template-parts/sections/security.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('security', BlockData::args($is_preview));
