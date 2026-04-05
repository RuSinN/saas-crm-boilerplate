<?php

declare(strict_types=1);

namespace App\Company\Infrastructure\Persistence;

use App\Company\Domain\Model\Company;
use App\Company\Domain\Repository\CompanyRepositoryInterface;
use Doctrine\DBAL\Query\QueryBuilder as DbalQueryBuilder;
use Doctrine\ORM\EntityManagerInterface;

final class DoctrineCompanyRepository implements CompanyRepositoryInterface
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    public function findById(string $id): ?Company
    {
        $entity = $this->em->find(CompanyEntity::class, $id);

        return $entity ? $this->toDomain($entity) : null;
    }

    public function findPaginated(int $page, int $limit, array $filters): array
    {
        $qb = $this->em->getConnection()->createQueryBuilder()
            ->select('id, name, created_at, updated_at')
            ->from('companies')
            ->orderBy('name', 'ASC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit);

        $this->applyFilters($qb, $filters);

        return array_map(
            fn(array $row) => new Company(
                id:        $row['id'],
                name:      $row['name'],
                createdAt: new \DateTimeImmutable($row['created_at']),
                updatedAt: new \DateTimeImmutable($row['updated_at']),
            ),
            $qb->fetchAllAssociative(),
        );
    }

    public function countAll(array $filters): int
    {
        $qb = $this->em->getConnection()->createQueryBuilder()
            ->select('COUNT(id)')
            ->from('companies');

        $this->applyFilters($qb, $filters);

        return (int) $qb->fetchOne();
    }

    public function save(Company $company): void
    {
        $entity = new CompanyEntity(
            id:        $company->getId(),
            name:      $company->getName(),
            createdAt: $company->getCreatedAt(),
            updatedAt: $company->getUpdatedAt(),
        );

        $this->em->persist($entity);
        $this->em->flush();
    }

    public function update(Company $company): void
    {
        $entity = $this->em->find(CompanyEntity::class, $company->getId());

        if (null === $entity) {
            return;
        }

        $entity->setName($company->getName());
        $entity->setUpdatedAt($company->getUpdatedAt());

        $this->em->flush();
    }

    public function delete(string $id): void
    {
        $entity = $this->em->find(CompanyEntity::class, $id);

        if (null !== $entity) {
            $this->em->remove($entity);
            $this->em->flush();
        }
    }

    private function toDomain(CompanyEntity $entity): Company
    {
        return new Company(
            id:        $entity->getId(),
            name:      $entity->getName(),
            createdAt: $entity->getCreatedAt(),
            updatedAt: $entity->getUpdatedAt(),
        );
    }

    private function applyFilters(DbalQueryBuilder $qb, array $filters): void
    {
        if (!empty($filters['name'])) {
            $qb->andWhere('name ILIKE :name')
               ->setParameter('name', '%' . $filters['name'] . '%');
        }
    }
}
