<?php

namespace App\Repository;

use App\Entity\ActivityLog;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

/**
 * @extends ServiceEntityRepository<ActivityLog>
 */
class ActivityLogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ActivityLog::class);
    }

    /**
     * Find activity logs by filters (alternative method)
     */
    public function findByFilters(?string $action, ?string $role, ?string $dateFrom, ?string $dateTo): array
    {
        $qb = $this->createQueryBuilder('a')
            ->orderBy('a.createAt', 'DESC');

        if ($action) {
            $qb->andWhere('a.action = :action')
                ->setParameter('action', $action);
        }

        if ($role) {
            $qb->andWhere('a.role LIKE :role')
                ->setParameter('role', '%' . $role . '%');
        }

        if ($dateFrom) {
            $qb->andWhere('a.createAt >= :date_from')
                ->setParameter('date_from', new \DateTime($dateFrom . ' 00:00:00'));
        }

        if ($dateTo) {
            $qb->andWhere('a.createAt <= :date_to')
                ->setParameter('date_to', new \DateTime($dateTo . ' 23:59:59'));
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Find activity logs with optional filters
     */
    public function findFiltered(array $filters = []): array
    {
        $qb = $this->createQueryBuilder('a')
            ->orderBy('a.createAt', 'DESC');

        if (!empty($filters['action'])) {
            $qb->andWhere('a.action = :action')
                ->setParameter('action', $filters['action']);
        }

        if (!empty($filters['role'])) {
            $qb->andWhere('a.role LIKE :role')
                ->setParameter('role', '%' . $filters['role'] . '%');
        }

        if (!empty($filters['date_from'])) {
            $qb->andWhere('a.createAt >= :date_from')
                ->setParameter('date_from', new \DateTime($filters['date_from'] . ' 00:00:00'));
        }

        if (!empty($filters['date_to'])) {
            $qb->andWhere('a.createAt <= :date_to')
                ->setParameter('date_to', new \DateTime($filters['date_to'] . ' 23:59:59'));
        }

        if (!empty($filters['username'])) {
            $qb->andWhere('a.username LIKE :username')
                ->setParameter('username', '%' . $filters['username'] . '%');
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Find recent activity logs (last N records)
     */
    public function findRecent(int $limit = 10): array
    {
        return $this->createQueryBuilder('a')
            ->orderBy('a.createAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Find activity logs by user
     */
    public function findByUser($user): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.user = :user')
            ->setParameter('user', $user)
            ->orderBy('a.createAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find activity logs by date range
     */
    public function findByDateRange(\DateTime $startDate, \DateTime $endDate): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.createAt >= :startDate')
            ->andWhere('a.createAt <= :endDate')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->orderBy('a.createAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Get activity statistics
     */
    public function getActivityStats(): array
    {
        $stats = [];

        // Total logs
        $stats['total'] = $this->count([]);

        // Logs by action
        $qb = $this->createQueryBuilder('a');
        $qb->select('a.action, COUNT(a.id) as count')
            ->groupBy('a.action')
            ->orderBy('count', 'DESC');

        $actionStats = $qb->getQuery()->getResult();
        $stats['by_action'] = array_column($actionStats, 'count', 'action');

        // Recent activity (last 24 hours)
        $yesterday = new \DateTime('-1 day');
        $stats['recent_24h'] = $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->andWhere('a.createAt >= :yesterday')
            ->setParameter('yesterday', $yesterday)
            ->getQuery()
            ->getSingleScalarResult();

        return $stats;
    }
}