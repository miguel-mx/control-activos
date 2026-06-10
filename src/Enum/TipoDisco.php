<?php

namespace App\Enum;

enum TipoDisco: string
{
    case SSD = 'SSD';
    case HDD = 'HDD';
    case NVMe = 'NVMe';
    case EMMC = 'eMMC';

    public function label(): string
    {
        return match($this) {
            self::SSD  => 'SSD',
            self::HDD  => 'HDD',
            self::NVMe => 'NVMe',
            self::EMMC => 'eMMC',
        };
    }
}
