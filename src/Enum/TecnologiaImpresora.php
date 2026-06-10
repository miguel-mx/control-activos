<?php

namespace App\Enum;

enum TecnologiaImpresora: string
{
    case Inkjet = 'inkjet';
    case Laser  = 'laser';

    public function label(): string
    {
        return match($this) {
            self::Inkjet => 'Inyección de tinta',
            self::Laser  => 'Láser',
        };
    }
}
