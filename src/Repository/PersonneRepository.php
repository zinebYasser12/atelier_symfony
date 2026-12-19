<?php

namespace App\Repository;

use App\Entity\Personne;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PersonneRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Personne::class);
    }

    public function findAvecMachines(): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.machines', 'm')->addSelect('m')
            ->orderBy('p.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
