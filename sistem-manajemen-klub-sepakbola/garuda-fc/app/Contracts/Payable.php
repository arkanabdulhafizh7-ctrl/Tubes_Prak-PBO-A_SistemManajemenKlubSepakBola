<?php

declare(strict_types=1);

namespace App\Contracts;

/** Kontrak untuk siapa pun yang digaji klub (dipakai Player dan Coach). */
interface Payable
{
    public function calculateSalary(): float;
}
