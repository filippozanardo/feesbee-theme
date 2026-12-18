<?php

/**
 * Blocco feesbee/faq-categories: passa i campi ACF alla sezione template-parts/sections/faq-categories.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('faq-categories', BlockData::args($is_preview));
