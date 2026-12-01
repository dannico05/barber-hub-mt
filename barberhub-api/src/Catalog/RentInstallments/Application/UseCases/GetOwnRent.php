<?php

declare(strict_types=1);

namespace Src\Catalog\RentInstallments\Application\UseCases;

use DateTimeImmutable;
use Src\Catalog\RentInstallments\Application\DTOs\OwnRent;
use Src\Catalog\RentInstallments\Application\DTOs\RentInstallmentSummary;
use Src\Catalog\RentInstallments\Domain\Contracts\RentInstallmentRepository;
use Src\Catalog\RentInstallments\Domain\Entities\RentInstallment;
use Src\Shared\Domain\Contracts\BarbershopContext;

final readonly class GetOwnRent
{
    /** Receive the installments port and the barbershop in context. */
    public function __construct(private RentInstallmentRepository $installments, private BarbershopContext $context) {}

    /**
     * The rent of the current barbershop as its owner sees it (RF-59, PL-06): every installment, the pending months and the amount one payment
     * settles now. The pending months are the overdue unpaid installments, counted; one that falls due later is shown but is not owed yet (PL-05).
     * It reads under the row security of the barbershop, so it never shows another one's.
     */
    public function execute(DateTimeImmutable $now): OwnRent
    {
        $installments = $this->installments->allOf($this->context->current());
        $overdue = array_values(array_filter($installments, static fn (RentInstallment $installment): bool => $installment->isOverdueAt($now)));

        return new OwnRent(
            count($overdue),
            array_sum(array_map(static fn (RentInstallment $installment): int => $installment->amount->colones, $overdue)),
            array_map(static fn (RentInstallment $installment): RentInstallmentSummary => new RentInstallmentSummary(
                $installment->dueOn->format('Y-m-d'),
                $installment->amount->colones,
                $installment->status->value,
            ), $installments),
        );
    }
}
