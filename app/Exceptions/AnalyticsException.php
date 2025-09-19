<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class AnalyticsException extends Exception
{
    public function __construct(string $message = "Analytics error", int $code = 500, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
