<?php

declare(strict_types=1);

namespace App\Contact\Infrastructure\Persistence;

use App\Contact\Domain\Model\Contact;
use App\Contact\Domain\Repository\ContactRepositoryInterface;
use Doctrine\DBAL\Query\QueryBuilder as DbalQueryBuilder;
use Doctrine\ORM\EntityManagerInterface;

final class DoctrineContactRepository implements ContactRepositoryInterface
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    public function findById(string $id, string $companyId): ?Contact
    {
        $entity = $this->em->getRepository(ContactEntity::class)
            ->findOneBy(['id' => $id, 'companyId' => $companyId]);

        return $entity ? $this->toDomain($entity) : null;
    }

    public function findPaginated(int $page, int $limit, array $filters, string $companyId): array
    {
        $qb = $this->em->getConnection()->createQueryBuilder()
            ->select('id, customer_id, company_id, name, email, phone, created_at, updated_at')
            ->from('contacts')
            ->where('company_id = :companyId')
            ->setParameter('companyId', $companyId)
            ->orderBy('name', 'ASC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit);

        $this->applyFilters($qb, $filters);

        return array_map(
            fn(array $row) => new Contact(
                id:         $row['id'],
                customerId: $row['customer_id'],
                companyId:  $row['company_id'],
                name:       $row['name'],
                email:      $row['email'],
                phone:      $row['phone'],
                createdAt:  new \DateTimeImmutable($row['created_at']),
                updatedAt:  new \DateTimeImmutable($row['updated_at']),
            ),
            $qb->fetchAllAssociative(),
        );
    }

    public function countAll(array $filters, string $companyId): int
    {
        $qb = $this->em->getConnection()->createQueryBuilder()
            ->select('COUNT(id)')
            ->from('contacts')
            ->where('company_id = :companyId')
            ->setParameter('companyId', $companyId);

        $this->applyFilters($qb, $filters);

        return (int) $qb->fetchOne();
    }

    public function save(Contact $contact): void
    {
        $entity = new ContactEntity(
            id:         $contact->getId(),
            customerId: $contact->getCustomerId(),
            companyId:  $contact->getCompanyId(),
            name:       $contact->getName(),
            email:      $contact->getEmail(),
            phone:      $contact->getPhone(),
            createdAt:  $contact->getCreatedAt(),
            updatedAt:  $contact->getUpdatedAt(),
        );

        $this->em->persist($entity);
        $this->em->flush();
    }

    public function update(Contact $contact): void
    {
        $entity = $this->em->find(ContactEntity::class, $contact->getId());

        if (null === $entity) {
            return;
        }

        $entity->setCustomerId($contact->getCustomerId());
        $entity->setName($contact->getName());
        $entity->setEmail($contact->getEmail());
        $entity->setPhone($contact->getPhone());
        $entity->setUpdatedAt($contact->getUpdatedAt());

        $this->em->flush();
    }

    public function delete(string $id): void
    {
        $entity = $this->em->find(ContactEntity::class, $id);

        if (null !== $entity) {
            $this->em->remove($entity);
            $this->em->flush();
        }
    }

    private function toDomain(ContactEntity $entity): Contact
    {
        return new Contact(
            id:         $entity->getId(),
            customerId: $entity->getCustomerId(),
            companyId:  $entity->getCompanyId(),
            name:       $entity->getName(),
            email:      $entity->getEmail(),
            phone:      $entity->getPhone(),
            createdAt:  $entity->getCreatedAt(),
            updatedAt:  $entity->getUpdatedAt(),
        );
    }

    private function applyFilters(DbalQueryBuilder $qb, array $filters): void
    {
        if (!empty($filters['customer_id'])) {
            $qb->andWhere('customer_id = :customerId')
               ->setParameter('customerId', $filters['customer_id']);
        }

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
