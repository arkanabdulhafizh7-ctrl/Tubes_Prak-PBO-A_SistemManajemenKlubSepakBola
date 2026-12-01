<?php

declare(strict_types=1);

namespace App\Domain;

abstract class Person
{
    public function __construct(
        protected string $name,
        protected int $age,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    abstract public function getRole(): string;
}
