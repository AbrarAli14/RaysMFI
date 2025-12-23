<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

final class CityNotFoundException extends RuntimeException
{
    public function __construct(int $cityId)
    {
        parent::__construct("City with ID {$cityId} was not found.");
    }
}
