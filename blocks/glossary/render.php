<?php

/**
 * Blocco feesbee/glossary: passa i campi ACF alla sezione template-parts/sections/glossary.php.
 * Campi vuoti = testi di esempio della libreria.
 *
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Acf\BlockData;
use Feesbee\Support\View;

View::section('glossary', BlockData::args($is_preview));
