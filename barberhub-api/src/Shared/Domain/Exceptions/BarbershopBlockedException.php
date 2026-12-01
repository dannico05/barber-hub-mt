<?php

declare(strict_types=1);

namespace Src\Shared\Domain\Exceptions;

final class BarbershopBlockedException extends BusinessRuleException
{
    /** Build the exception for a request to a barbershop that the platform blocked for unpaid rent (RF-59, PL-08). */
    public static function create(): self
    {
        return new self('shared.barbershop_blocked');
    }

    /** The barbershop is not available: the stable type of RF-59. */
    public function rule(): string
    {
        return 'barberia-bloqueada';
    }
}
