<?php

namespace ashupithava\ModelAuditor\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static static withReason(string $reason)
 * @method static string|null flushReason()
 * @method static void disable()
 * @method static void enable()
 * @method static bool isEnabled()
 * @method static mixed withoutAuditing(callable $callback)
 *
 * @see \ashupithava\ModelAuditor\AuditorManager
 */
class Auditor extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'auditor';
    }
}
