<?php

declare(strict_types=1);

namespace App\Customer\Domain\Exception;

final class CustomerEmailAlreadyExistsException extends \RuntimeException
{
    public function __construct(string $email)
    {
        parent::__construct(sprintf('A customer with email "%s" already exists.', $email));
    }
}
