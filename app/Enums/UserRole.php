<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasColor, HasLabel
{
    case Customer = 'customer';
    case Provider = 'provider';

    public function getLabel(): string
    {
        return match ($this) {
            self::Customer => 'Hizmet alan',
            self::Provider => 'Hizmet veren',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Customer => 'info',
            self::Provider => 'primary',
        };
    }
}
