<?php

namespace App\Controller;

use App\Entity\Machine;
use App\Repository\MachineRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MachineController extends AbstractController
{
    #[Route('/machines', name: 'machines_index')]
    public function index(MachineRepository $repository): Response
    {
        return $this->render('machine/index.html.twig', [
            'machines' => $repository->findAvecPersonneEtInterventions(),
        ]);
    }

    #[Route('/machines/{id}', name: 'machines_show', requirements: ['id' => '\d+'])]
    public function show(Machine $machine): Response
    {
        return $this->render('machine/show.html.twig', ['machine' => $machine]);
    }
}
