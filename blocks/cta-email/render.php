<?php

/**
 * Blocco feesbee/cta-email: passa i campi ACF alla sezione template-parts/sections/cta-email.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('cta-email', BlockData::args($is_preview));
