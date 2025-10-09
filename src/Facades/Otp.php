<?php

namespace Turahe\Otp\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method \Turahe\Otp\Models\OtpToken generate(string|int $identity, int $expiresAt = 10)
 * @method bool validate(string|int $identity, string $token)
 */
class Otp extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'otp';
    }
}
