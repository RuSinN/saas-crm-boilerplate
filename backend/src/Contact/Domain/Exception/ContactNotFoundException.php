<?php

declare(strict_types=1);

namespace App\Contact\Domain\Exception;

final class ContactNotFoundException extends \RuntimeException
{
    public function __construct(string $id)
    {
        parent::__construct(sprintf('Contact "%s" not found.', $id));
    }
}
