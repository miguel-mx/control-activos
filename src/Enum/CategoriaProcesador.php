<?php

namespace App\Enum;

enum CategoriaProcesador: string
{
    case Desktop = 'desktop';
    case Laptop  = 'laptop';
    case Mobile  = 'mobile';
    case Server  = 'server';

    public function label(): string
    {
        return match($this) {
            self::Desktop => 'Desktop',
            self::Laptop  => 'Laptop',
            self::Mobile  => 'Móvil',
            self::Server  => 'Servidor',
        };
    }
}
