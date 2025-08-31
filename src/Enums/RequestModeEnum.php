<?php

declare(strict_types=1);

namespace Thinkycz\LaravelCore\Enums;

enum RequestModeEnum: string
{
    case DEFAULT = 'DEFAULT';

    case SELECT = 'SELECT';

    case COUNT = 'COUNT';

    /**
     * Get possible values.
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return \array_map(static fn(self $case): string => $case->value, self::cases());
    }
}
