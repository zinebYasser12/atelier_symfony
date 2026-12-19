<?php

namespace App\Repository;

use App\Entity\Machine;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MachineRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Machine::class);
    }

    public function findAvecPersonneEtInterventions(): array
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.personne', 'p')->addSelect('p')
            ->leftJoin('m.interventions', 'i')->addSelect('i')
            ->orderBy('m.serie', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
