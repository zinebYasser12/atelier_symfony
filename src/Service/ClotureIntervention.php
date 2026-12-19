<?php

namespace App\Service;

use App\Entity\Intervention;
use Doctrine\ORM\EntityManagerInterface;

class ClotureIntervention
{
    public function __construct(
        private EntityManagerInterface $manager,
        private Notificateur $notificateur,
    ) {}

    public function cloturer(Intervention $intervention): void
    {
        $intervention->setStatut('clos');
        $this->manager->flush();

        $machine = $intervention->getMachine();
        $this->notificateur->prevenir(
            $machine->getPersonne(),
            sprintf('Votre machine %s est réparée.', $machine->getSerie()),
        );
    }
}
