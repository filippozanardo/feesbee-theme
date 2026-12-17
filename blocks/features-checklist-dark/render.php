<?php

/**
 * Blocco feesbee/features-checklist-dark: passa i campi ACF alla sezione template-parts/sections/features-checklist-dark.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('features-checklist-dark', BlockData::args($is_preview));
