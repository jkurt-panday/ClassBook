<?php

namespace App\Repository;

use App\Entity\Announcement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Announcement>
 */
class AnnouncementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Announcement::class);
    }

    /**
     * Find active announcements for a specific audience
     */
    public function findActiveByAudience(string $audience): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.is_active = :active')
            ->andWhere('a.target_audience IN (:audiences)')
            ->setParameter('active', true)
            ->setParameter('audiences', $audience === 'all' ? ['all'] : ['all', $audience])
            ->orderBy('a.created_at', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find active announcements for all audiences (admin view)
     */
    public function findAllActive(): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.is_active = :active')
            ->setParameter('active', true)
            ->orderBy('a.created_at', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find announcements created by a specific teacher
     */
    public function findByCreator(int $teacherId): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.created_by = :teacherId')
            ->setParameter('teacherId', $teacherId)
            ->orderBy('a.created_at', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find recent announcements (last 30 days)
     */
    public function findRecent(int $days = 30): array
    {
        $date = new \DateTimeImmutable("-{$days} days");

        return $this->createQueryBuilder('a')
            ->andWhere('a.created_at >= :date')
            ->andWhere('a.is_active = :active')
            ->setParameter('date', $date)
            ->setParameter('active', true)
            ->orderBy('a.created_at', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Count announcements by audience
     */
    public function countByAudience(string $audience): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->andWhere('a.target_audience = :audience')
            ->andWhere('a.is_active = :active')
            ->setParameter('audience', $audience)
            ->setParameter('active', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Find announcements with pagination for admin
     */
    public function findPaginated(int $page = 1, int $limit = 10): array
    {
        $offset = ($page - 1) * $limit;

        return $this->createQueryBuilder('a')
            ->leftJoin('a.created_by', 't')
            ->addSelect('t')
            ->orderBy('a.created_at', 'DESC')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Get total count for pagination
     */
    public function getTotalCount(): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
