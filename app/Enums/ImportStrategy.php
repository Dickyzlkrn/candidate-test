<?php

namespace App\Enums;

enum ImportStrategy: string
{
    case Manual = 'manual';
    case Overwrite = 'overwrite';
    case Skip = 'skip';
    case Reject = 'reject';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
