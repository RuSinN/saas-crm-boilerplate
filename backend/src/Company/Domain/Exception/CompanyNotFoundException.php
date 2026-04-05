<?php

declare(strict_types=1);

namespace App\Company\Domain\Exception;

final class CompanyNotFoundException extends \RuntimeException
{
    public function __construct(string $id)
    {
        parent::__construct(sprintf('Company "%s" not found.', $id));
    }
}
