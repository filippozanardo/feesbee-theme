<?php

declare(strict_types=1);

namespace Feesbee\Contracts;

/**
 * Un servizio del tema: registra i propri hook WordPress.
 */
interface Service
{
    public function register(): void;
}
