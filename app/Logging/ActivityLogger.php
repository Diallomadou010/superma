<?php

namespace App\Logging;

use Illuminate\Support\Facades\Log;

class ActivityLogger
{
    /**
     * Log an informational message to the default daily log channel.
     */
    public static function info(string $message, array $context = []): void
    {
        Log::channel('sales')->info($message, $context);
    }

    /**
     * Log an error message to the default daily log channel.
     */
    public static function error(string $message, array $context = []): void
    {
        Log::channel('sales')->error($message, $context);
    }

    /**
     * Log any custom level message.
     */
    public static function log(string $level, string $message, array $context = []): void
    {
        Log::channel('sales')->log($level, $message, $context);
    }
}
