<?php

namespace App\Repository;

use App\Entity\Piece;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PieceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Piece::class);
    }

    public function findAvecInterventions(): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.interventions', 'i')->addSelect('i')
            ->orderBy('p.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findUneAvecInterventionsEtMachines(int $id): ?Piece
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.interventions', 'i')->addSelect('i')
            ->leftJoin('i.machine', 'm')->addSelect('m')
            ->andWhere('p.id = :id')
            ->setParameter('id', $id)
            ->orderBy('i.id', 'ASC')
            ->getQuery()
            ->getOneOrNullResult();
    }
}
