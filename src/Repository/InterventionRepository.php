<?php

namespace App\Repository;

use App\Entity\Intervention;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class InterventionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Intervention::class);
    }

    public function chercherOuvertes(string $mot): array
    {
        $qb = $this->createQueryBuilder('i')
            ->leftJoin('i.machine', 'm')->addSelect('m')
            ->andWhere('i.statut != :clos')
            ->setParameter('clos', 'clos')
            ->orderBy('i.id', 'ASC');

        if ($mot !== '') {
            $qb->andWhere('LOWER(i.description) LIKE :mot')
                ->setParameter('mot', '%' . mb_strtolower($mot) . '%');
        }

        return $qb->getQuery()->getResult();
    }
}
