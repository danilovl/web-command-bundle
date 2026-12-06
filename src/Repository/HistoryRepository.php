<?php declare(strict_types=1);

namespace Danilovl\WebCommandBundle\Repository;

use Danilovl\WebCommandBundle\Entity\{
    Command,
    History
};
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use SortDirection;

/**
 * @extends ServiceEntityRepository<History>
 */
class HistoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, History::class);
    }

    /**
     * @return History[]
     */
    public function getByCommandLatestFirst(Command $command, int $limit, int $offset): array
    {
        /** @var History[] $result */
        $result = $this->createQueryBuilder('history')
            ->where('history.command = :command')
            ->setParameter('command', $command)
            ->orderBy('history.createdAt', SortDirection::Descending)
            ->setMaxResults($limit)
            ->setFirstResult($offset)
            ->getQuery()
            ->getResult();

        return $result;
    }
}
