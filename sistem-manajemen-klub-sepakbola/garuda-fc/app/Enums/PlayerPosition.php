<?php

declare(strict_types=1);

namespace App\Enums;

enum PlayerPosition: string
{
    case GOALKEEPER = 'GK';
    case DEFENDER = 'DF';
    case MIDFIELDER = 'MF';
    case FORWARD = 'FW';

    /** Pengali gaji berdasarkan posisi. */
    public function salaryMultiplier(): float
    {
        return match ($this) {
            self::GOALKEEPER => 1.0,
            self::DEFENDER => 1.1,
            self::MIDFIELDER => 1.2,
            self::FORWARD => 1.5,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::GOALKEEPER => 'Kiper',
            self::DEFENDER => 'Bek',
            self::MIDFIELDER => 'Gelandang',
            self::FORWARD => 'Penyerang',
        };
    }
}
