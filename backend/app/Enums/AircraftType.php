<?php

namespace App\Enums;

enum AircraftType: string
{
    case ATR = 'ATR';
    case AIRBUS = 'Airbus 320';
    case BOEING = 'Boeing 737 Max';

    public function rowRange()
    {
        return match ($this) {
            self::ATR => range(1, 18),
            self::AIRBUS => range(1, 32),
            self::BOEING => range(1, 32),
        };
    }

    public function seatsPerRow()
    {
        return match ($this) {
            self::ATR => ['A', 'C', 'D', 'F'],
            self::AIRBUS => ['A', 'B', 'C', 'D', 'E', 'F'],
            self::BOEING => ['A', 'B', 'C', 'D', 'E', 'F']
        };
    }
}
