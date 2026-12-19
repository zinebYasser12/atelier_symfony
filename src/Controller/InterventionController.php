<?php

namespace App\Controller;

use App\Entity\Intervention;
use App\Repository\InterventionRepository;
use App\Service\ClotureIntervention;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\HttpKernel\Attribute\IsSignatureValid;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class InterventionController extends AbstractController
{
    #[Route('/', name: 'accueil')]
    public function accueil(): Response
    {
        return $this->redirectToRoute('interventions_index');
    }

    #[Route('/interventions', name: 'interventions_index')]
    public function index(Request $request, InterventionRepository $interventions): Response
    {
        $mot = trim($request->query->getString('q'));

        return $this->render('intervention/index.html.twig', [
            'interventions' => $interventions->chercherOuvertes($mot),
            'mot' => $mot,
        ]);
    }

    #[Route('/interventions/{id}', name: 'interventions_show', requirements: ['id' => '\d+'])]
    public function show(Intervention $intervention, UriSigner $signer): Response
    {
        $lienSuivi = $signer->sign(
            $this->generateUrl('interventions_suivi', ['id' => $intervention->getId()],
                UrlGeneratorInterface::ABSOLUTE_URL),
            new \DateInterval('P7D'),
        );

        return $this->render('intervention/show.html.twig', [
            'intervention' => $intervention,
            'lienSuivi' => $lienSuivi,
        ]);
    }

    #[Route('/interventions/{id}/cloture', name: 'interventions_cloturer',
        requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsCsrfTokenValid('cloturer')]
    #[IsGranted('INTERVENTION_CLOTURER', subject: 'intervention')]
    public function cloturer(Intervention $intervention, ClotureIntervention $cloture): Response
    {
        $cloture->cloturer($intervention);

        return $this->redirectToRoute('interventions_show', ['id' => $intervention->getId()]);
    }

    #[Route('/suivi/{id}', name: 'interventions_suivi', requirements: ['id' => '\d+'])]
    #[IsSignatureValid]
    public function suivi(Intervention $intervention): Response
    {
        return new Response(
            sprintf('Intervention %d : %s', $intervention->getId(), $intervention->getStatut()),
            headers: ['Content-Type' => 'text/plain; charset=UTF-8'],
        );
    }
}
