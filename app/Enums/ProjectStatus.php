<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::Draft => 'Bozza',
            self::Active => 'Attivo',
            self::Completed => 'Completato',
            self::Cancelled => 'Annullato',
        };
    }
}
