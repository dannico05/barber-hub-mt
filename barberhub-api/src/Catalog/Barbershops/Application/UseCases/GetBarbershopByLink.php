<?php

declare(strict_types=1);

namespace Src\Catalog\Barbershops\Application\UseCases;

use Src\Catalog\Barbershops\Application\Contracts\PublicBarbershopReader;
use Src\Catalog\Barbershops\Application\DTOs\PublicBarbershop;
use Src\Catalog\Barbershops\Domain\Exceptions\BarbershopNotFoundException;
use Src\Catalog\Barbershops\Domain\ValueObjects\PublicLink;
use Src\Shared\Domain\Exceptions\BarbershopBlockedException;
use Src\Shared\Domain\Exceptions\InvalidValueException;

final readonly class GetBarbershopByLink
{
    /** Receive the port that reads barbershops by their link. */
    public function __construct(private PublicBarbershopReader $reader) {}

    /** Return the public data of the barbershop a link opens; a malformed link opens none, so it is not queried (RF-02). A blocked barbershop answers `barberia-bloqueada` (RF-59). */
    public function execute(string $link): PublicBarbershop
    {
        try {
            $link = new PublicLink($link);
        } catch (InvalidValueException) {
            throw BarbershopNotFoundException::create();
        }

        $barbershop = $this->reader->findByLink($link) ?? throw BarbershopNotFoundException::create();

        // A blocked barbershop shows nothing of itself through its link (RF-59, PL-08): the customer is told it is not available.
        if ($barbershop->blocked) {
            throw BarbershopBlockedException::create();
        }

        return $barbershop;
    }
}
