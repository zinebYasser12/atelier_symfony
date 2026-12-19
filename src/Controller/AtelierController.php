<?php

namespace App\Controller;

use App\Service\StatistiquesAtelier;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AtelierController extends AbstractController
{
    #[Route('/atelier', name: 'atelier')]
    public function index(StatistiquesAtelier $stats): Response
    {
        return $this->render('atelier/index.html.twig', [
            'ouvertes' => $stats->interventionsOuvertes(),
            'jamaisUtilisees' => $stats->piecesJamaisUtilisees(),
        ]);
    }
}
