<?php

declare(strict_types=1);

namespace App\Customer\Application\DTO;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class PaginatedCustomersOutputDTO
{
    /** @param CustomerOutputDTO[] $customers */
    public function __construct(
        #[OA\Property(type: 'array', items: new OA\Items(ref: new Model(type: CustomerOutputDTO::class)))]
        public array $customers,
        #[OA\Property(type: 'integer', example: 42)]
        public int   $total,
        #[OA\Property(type: 'integer', example: 1)]
        public int   $page,
        #[OA\Property(type: 'integer', example: 20)]
        public int   $limit,
        #[OA\Property(type: 'integer', example: 3)]
        public int   $pages,
    ) {}
}
