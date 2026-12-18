<?php

/**
 * Blocco feesbee/author-box: passa i campi ACF alla sezione template-parts/sections/author-box.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('author-box', BlockData::args($is_preview));
