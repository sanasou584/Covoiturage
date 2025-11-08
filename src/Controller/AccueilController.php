<?php

namespace App\Controller;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\TrajetRepository;

final class AccueilController extends AbstractController
{
    /*#[Route('/accueil', name: 'app_accueil')]
    public function index(): Response
    {
        return $this->render('accueil/index.html.twig', [
            'controller_name' => 'AccueilController',
        ]);
    }*/

    #[Route('/covoiturage', name: 'app_home')]
    public function index(Request $request, TrajetRepository $trajetRepo): Response
    {
        $origin = $request->query->get('origin');
        $destination = $request->query->get('destination');
        $date = $request->query->get('date');

        $query = [];
        if ($origin) $query['originName'] = $origin;
        if ($destination) $query['destinationName'] = $destination;

        $trajets = [];
        if (!empty($query)) {
            $trajets = $trajetRepo->findBy($query);
        } else {
            // afficher seulement les trajets "publiés"
            $trajets = $trajetRepo->findBy(['status' => 'PUBLISHED']);
        }

        return $this->render('home/index.html.twig', [
            'trajets' => $trajets,
            'origin' => $origin,
            'destination' => $destination,
            'date' => $date,
        ]);
    }
}
