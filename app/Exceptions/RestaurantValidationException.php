<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class RestaurantValidationException extends Exception
{
    public function __construct(string $message = "Restaurant validation error", int $code = 400, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
