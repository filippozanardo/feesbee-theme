<?php

/**
 * Blocco feesbee/contact-cards: passa i campi ACF alla sezione template-parts/sections/contact-cards.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('contact-cards', BlockData::args($is_preview));
