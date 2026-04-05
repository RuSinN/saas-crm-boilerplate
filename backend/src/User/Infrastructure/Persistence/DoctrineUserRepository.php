<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Persistence;

use App\User\Domain\Model\User;
use App\User\Domain\Repository\UserRepositoryInterface;
use Doctrine\DBAL\Query\QueryBuilder as DbalQueryBuilder;
use Doctrine\ORM\EntityManagerInterface;

final class DoctrineUserRepository implements UserRepositoryInterface
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    public function findById(string $id, string $companyId): ?User
    {
        $entity = $this->em->getRepository(UserEntity::class)
            ->findOneBy(['id' => $id, 'companyId' => $companyId]);

        return $entity ? $this->toDomain($entity) : null;
    }

    public function findByEmail(string $email): ?User
    {
        $entity = $this->em->getRepository(UserEntity::class)->findOneBy(['email' => $email]);

        return $entity ? $this->toDomain($entity) : null;
    }

    public function findPaginated(int $page, int $limit, array $filters, string $companyId): array
    {
        // DBAL QueryBuilder (native SQL) is used here so that PostgreSQL-specific
        // expressions like `roles::text LIKE ?` work without custom DQL functions.
        $qb = $this->em->getConnection()->createQueryBuilder()
            ->select('id, email, password, roles, company_id')
            ->from('users')
            ->where('company_id = :companyId')
            ->setParameter('companyId', $companyId)
            ->orderBy('email', 'ASC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit);

        $this->applyFilters($qb, $filters);

        return array_map(
            fn(array $row) => new User(
                id:             $row['id'],
                email:          $row['email'],
                hashedPassword: $row['password'],
                companyId:      $row['company_id'],
                roles:          json_decode($row['roles'], true),
            ),
            $qb->fetchAllAssociative(),
        );
    }

    public function countAll(array $filters, string $companyId): int
    {
        $qb = $this->em->getConnection()->createQueryBuilder()
            ->select('COUNT(id)')
            ->from('users')
            ->where('company_id = :companyId')
            ->setParameter('companyId', $companyId);

        $this->applyFilters($qb, $filters);

        return (int) $qb->fetchOne();
    }

    public function save(User $user): void
    {
        $entity = new UserEntity(
            id:        $user->getId(),
            email:     $user->getEmail(),
            password:  $user->getHashedPassword(),
            companyId: $user->getCompanyId(),
            roles:     $user->getRoles(),
        );

        $this->em->persist($entity);
        $this->em->flush();
    }

    public function update(User $user): void
    {
        $entity = $this->em->find(UserEntity::class, $user->getId());

        // Caller (use case) confirms existence before update.
        if (null === $entity) {
            return;
        }

        $entity->setEmail($user->getEmail());
        $entity->setPassword($user->getHashedPassword());
        $entity->setRoles($user->getRoles());

        $this->em->flush();
    }

    public function delete(string $id): void
    {
        $entity = $this->em->find(UserEntity::class, $id);

        if (null !== $entity) {
            $this->em->remove($entity);
            $this->em->flush();
        }
    }

    private function toDomain(UserEntity $entity): User
    {
        return new User(
            id:             $entity->getId(),
            email:          $entity->getEmail(),
            hashedPassword: $entity->getPassword(),
            companyId:      $entity->getCompanyId(),
            roles:          $entity->getRoles(),
        );
    }

    private function applyFilters(DbalQueryBuilder $qb, array $filters): void
    {
        if (!empty($filters['email'])) {
            $qb->andWhere('email LIKE :email')
               ->setParameter('email', '%' . $filters['email'] . '%');
        }

        if (!empty($filters['role'])) {
            // Cast json column to text for LIKE comparison (PostgreSQL-specific).
            $qb->andWhere('roles::text LIKE :role')
               ->setParameter('role', '%' . $filters['role'] . '%');
        }
    }
}
