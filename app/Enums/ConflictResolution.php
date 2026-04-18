<?php

namespace App\Enums;

enum ConflictResolution: string
{
    case KeepExisting = 'keep_existing';
    case AcceptIncoming = 'accept_incoming';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
