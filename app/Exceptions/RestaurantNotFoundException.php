<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class RestaurantNotFoundException extends Exception
{
    public function __construct(string $message = "Restaurant not found", int $code = 404, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
