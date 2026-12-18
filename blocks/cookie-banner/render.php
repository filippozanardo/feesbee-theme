<?php

/**
 * Blocco feesbee/cookie-banner: passa i campi ACF alla sezione template-parts/sections/cookie-banner.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('cookie-banner', BlockData::args($is_preview));
