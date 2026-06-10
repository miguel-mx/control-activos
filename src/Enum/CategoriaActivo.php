<?php

namespace App\Enum;

enum CategoriaActivo: string
{
    case Computer = 'computer';
    case Printer  = 'printer';
    case Tablet   = 'tablet';
    case Server   = 'server';
    case None     = 'none';

    public function label(): string
    {
        return match($this) {
            self::Computer => 'Computadora',
            self::Printer  => 'Impresora',
            self::Tablet   => 'Tablet',
            self::Server   => 'Servidor',
            self::None     => 'Sin detalle',
        };
    }
}
