<?php

declare(strict_types=1);

namespace App\Customer\Infrastructure\Persistence;

use App\Customer\Domain\Model\Customer;
use App\Customer\Domain\Repository\CustomerRepositoryInterface;
use Doctrine\DBAL\Query\QueryBuilder as DbalQueryBuilder;
use Doctrine\ORM\EntityManagerInterface;

final class DoctrineCustomerRepository implements CustomerRepositoryInterface
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    public function findById(string $id, string $companyId): ?Customer
    {
        $entity = $this->em->getRepository(CustomerEntity::class)
            ->findOneBy(['id' => $id, 'companyId' => $companyId]);

        return $entity ? $this->toDomain($entity) : null;
    }

    public function findByIdAndCompanyId(string $id, string $companyId): ?Customer
    {
        return $this->findById($id, $companyId);
    }

    public function findByEmail(string $email): ?Customer
    {
        $entity = $this->em->getRepository(CustomerEntity::class)->findOneBy(['email' => $email]);

        return $entity ? $this->toDomain($entity) : null;
    }

    public function findPaginated(int $page, int $limit, array $filters, string $companyId): array
    {
        $qb = $this->em->getConnection()->createQueryBuilder()
            ->select('id, name, email, phone, company_id, created_at, updated_at')
            ->from('customers')
            ->where('company_id = :companyId')
            ->setParameter('companyId', $companyId)
            ->orderBy('name', 'ASC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit);

        $this->applyFilters($qb, $filters);

        return array_map(
            fn(array $row) => new Customer(
                id:        $row['id'],
                name:      $row['name'],
                email:     $row['email'],
                phone:     $row['phone'],
                companyId: $row['company_id'],
                createdAt: new \DateTimeImmutable($row['created_at']),
                updatedAt: new \DateTimeImmutable($row['updated_at']),
            ),
            $qb->fetchAllAssociative(),
        );
    }

    public function countAll(array $filters, string $companyId): int
    {
        $qb = $this->em->getConnection()->createQueryBuilder()
            ->select('COUNT(id)')
            ->from('customers')
            ->where('company_id = :companyId')
            ->setParameter('companyId', $companyId);

        $this->applyFilters($qb, $filters);

        return (int) $qb->fetchOne();
    }

    public function save(Customer $customer): void
    {
        $entity = new CustomerEntity(
            id:        $customer->getId(),
            name:      $customer->getName(),
            email:     $customer->getEmail(),
            phone:     $customer->getPhone(),
            companyId: $customer->getCompanyId(),
            createdAt: $customer->getCreatedAt(),
            updatedAt: $customer->getUpdatedAt(),
        );

        $this->em->persist($entity);
        $this->em->flush();
    }

    public function update(Customer $customer): void
    {
        $entity = $this->em->find(CustomerEntity::class, $customer->getId());

        if (null === $entity) {
            return;
        }

        $entity->setName($customer->getName());
        $entity->setEmail($customer->getEmail());
        $entity->setPhone($customer->getPhone());
        $entity->setUpdatedAt($customer->getUpdatedAt());

        $this->em->flush();
    }

    public function delete(string $id): void
    {
        $entity = $this->em->find(CustomerEntity::class, $id);

        if (null !== $entity) {
            $this->em->remove($entity);
            $this->em->flush();
        }
    }

    private function toDomain(CustomerEntity $entity): Customer
    {
        return new Customer(
            id:        $entity->getId(),
            name:      $entity->getName(),
            email:     $entity->getEmail(),
            phone:     $entity->getPhone(),
            companyId: $entity->getCompanyId(),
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

        if (!empty($filters['email'])) {
            $qb->andWhere('email ILIKE :email')
               ->setParameter('email', '%' . $filters['email'] . '%');
        }

        if (!empty($filters['phone'])) {
            $qb->andWhere('phone ILIKE :phone')
               ->setParameter('phone', '%' . $filters['phone'] . '%');
        }
    }
}
