<?php

declare(strict_types=1);

namespace App\Helpers\Profiler;

class Memory
{
    /**
     * Get amount of memory allocated to PHP
     */
    public static function getUsage(): string
    {
        return self::format(memory_get_usage(true));
    }

    /**
     * Get the peak of memory allocated by PHP
     */
    public static function getPeakUsage(): string
    {
        return self::format(memory_get_peak_usage(true));
    }

    /**
     * Format size
     */
    private static function format(int $size): string
    {
        return round($size / (1024 * 1024), 2) . ' MB';
    }
}
