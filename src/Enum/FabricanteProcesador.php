<?php

namespace App\Enum;

enum FabricanteProcesador: string
{
    case Intel        = 'intel';
    case AMD          = 'amd';
    case AppleSilicon = 'apple_silicon';
    case Qualcomm     = 'qualcomm';
    case ARM          = 'arm';
    case Other        = 'other';

    public function label(): string
    {
        return match($this) {
            self::Intel        => 'Intel',
            self::AMD          => 'AMD',
            self::AppleSilicon => 'Apple Silicon',
            self::Qualcomm     => 'Qualcomm',
            self::ARM          => 'ARM',
            self::Other        => 'Otro',
        };
    }
}
