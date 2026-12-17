<?php

/**
 * Blocco feesbee/sdi-error-codes: passa i campi ACF alla sezione template-parts/sections/sdi-error-codes.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('sdi-error-codes', BlockData::args($is_preview));
