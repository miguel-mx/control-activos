<?php

namespace App\Enum;

enum FactorFormatoServidor: string
{
    case Tower = 'tower';
    case Rack  = 'rack';
    case Blade = 'blade';

    public function label(): string
    {
        return match($this) {
            self::Tower => 'Torre',
            self::Rack  => 'Rack',
            self::Blade => 'Blade',
        };
    }
}
