<?php

namespace App\Enum;

enum FactorFormatoPC: string
{
    case Laptop     = 'laptop';
    case Desktop    = 'desktop';
    case Workstation = 'workstation';
    case AllInOne   = 'all_in_one';

    public function label(): string
    {
        return match($this) {
            self::Laptop      => 'Laptop',
            self::Desktop     => 'Desktop',
            self::Workstation => 'Workstation',
            self::AllInOne    => 'All-in-One',
        };
    }
}
