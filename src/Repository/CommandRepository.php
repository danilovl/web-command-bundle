<?php declare(strict_types=1);

namespace Danilovl\WebCommandBundle\Repository;

use Danilovl\WebCommandBundle\Entity\Command;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use SortDirection;

/**
 * @extends ServiceEntityRepository<Command>
 */
class CommandRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Command::class);
    }

    /**
     * @return Command[]
     */
    public function getActiveOrderedByName(): array
    {
        /** @var Command[] $result */
        $result = $this->createQueryBuilder('command')
            ->where('command.active = :active')
            ->setParameter('active', true)
            ->orderBy('command.name', SortDirection::Ascending)
            ->getQuery()
            ->getResult();

        return $result;
    }
}
