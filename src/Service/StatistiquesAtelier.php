<?php

namespace App\Service;

use App\Repository\InterventionRepository;
use App\Repository\PieceRepository;

class StatistiquesAtelier
{
    public function __construct(
        private InterventionRepository $interventions,
        private PieceRepository $pieces,
    ) {}

    public function interventionsOuvertes(): int
    {
        return $this->interventions->count(['statut' => ['recu', 'en_cours']]);
    }

    public function piecesJamaisUtilisees(): int
    {
        return (int) $this->pieces->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->andWhere('p.interventions IS EMPTY')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
