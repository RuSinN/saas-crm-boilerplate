<?php

declare(strict_types=1);

namespace App\User\Domain\Exception;

final class UserEmailAlreadyExistsException extends \RuntimeException
{
    public function __construct(string $email)
    {
        parent::__construct(sprintf('A user with email "%s" already exists.', $email));
    }
}
