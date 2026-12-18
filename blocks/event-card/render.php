<?php

/**
 * Blocco feesbee/event-card: passa i campi ACF alla sezione template-parts/sections/event-card.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('event-card', BlockData::args($is_preview));
