<?php

namespace App\Enums;

enum RoleEnum: string
{
    // System roles
    case ADMIN = 'admin';
    case CITIZEN = 'citizen';
    case BC = 'bc';
    case ARO = 'aro';
    case DC = 'dc';
    case ACR = 'acr';
    case COMMISSIONER = 'commissioner';

    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match($this) {
            self::ADMIN => 'Administrator',
            self::CITIZEN => 'Citizen',

            self::BC => 'Bill Collector',
            self::ARO => 'Assistant Revenue Officer',
            self::DC => 'Deputy Commissioner',
            self::ACR => 'Assistant Commissioner (Revenue)',
            self::COMMISSIONER => 'Commissioner',
        };
    }
}
