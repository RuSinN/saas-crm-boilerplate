<?php

declare(strict_types=1);

namespace App\Company\Application\DTO;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

final readonly class PaginatedCompaniesOutputDTO
{
    /** @param CompanyOutputDTO[] $companies */
    public function __construct(
        #[OA\Property(type: 'array', items: new OA\Items(ref: new Model(type: CompanyOutputDTO::class)))]
        public array $companies,
        #[OA\Property(type: 'integer', example: 10)]
        public int   $total,
        #[OA\Property(type: 'integer', example: 1)]
        public int   $page,
        #[OA\Property(type: 'integer', example: 20)]
        public int   $limit,
        #[OA\Property(type: 'integer', example: 1)]
        public int   $pages,
    ) {}
}
