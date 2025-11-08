<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use App\Entity\Trajet;
use App\Form\TrajetType;
use App\Repository\TrajetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;


final class ConducteurController extends AbstractController
{
    /*#[Route('/conducteur', name: 'app_conducteur')]
    public function index(): Response
    {
        return $this->render('conducteur/index.html.twig', [
            'controller_name' => 'ConducteurController',
        ]);
    }*/
    #[Route('/conducteur/dashboard', name: 'conducteur_dashboard')]
    public function index(TrajetRepository $trajetRepo): Response
    {
        $conducteur = $this->getUser(); // conducteur connecté
        $trajets = $trajetRepo->findBy(['conducteur' => $conducteur]);

        return $this->render('conducteur/dashboard.html.twig', [
            'trajets' => $trajets,
        ]);
    }



    #[Route('/conducteur/trajet/ajouter', name: 'conducteur_trajet_ajouter')]
    public function newTrajet(Request $request, EntityManagerInterface $em): Response
    {
        $trajet = new Trajet();
        $form = $this->createForm(TrajetType::class, $trajet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $trajet->setConducteur($this->getUser());
            $trajet->setDateCreation(new \DateTimeImmutable());
            $em->persist($trajet);
            $em->flush();

            $this->addFlash('success', 'Trajet ajouté avec succès !');
            return $this->redirectToRoute('conducteur_dashboard');
        }

        return $this->render('conducteur/trajet_form.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/conducteur/trajet/{id}/modifier', name: 'conducteur_trajet_modifier')]
    public function editTrajet(Trajet $trajet, Request $request, EntityManagerInterface $em): Response
    {
       // $this->denyAccessUnlessGranted('ROLE_CONDUCTEUR');
        if ($trajet->getConducteur() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(TrajetType::class, $trajet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Trajet modifié avec succès !');
            return $this->redirectToRoute('conducteur_dashboard');
        }

        return $this->render('conducteur/trajet_form.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/conducteur/trajet/{id}/supprimer', name: 'conducteur_trajet_supprimer', methods: ['POST'])]
    public function deleteTrajet(Request $request, Trajet $trajet, EntityManagerInterface $em): Response
    {
        if ($trajet->getConducteur() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete'.$trajet->getId(), $request->request->get('_token'))) {
            $em->remove($trajet);
            $em->flush();
            $this->addFlash('success', 'Trajet supprimé avec succès.');
        }

        return $this->redirectToRoute('conducteur_dashboard');
    }
    #[Route('/conducteur/trajet/{id}/reservations', name: 'conducteur_trajet_reservations')]
    public function showReservations(Trajet $trajet): Response
    {
        if ($trajet->getConducteur() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('conducteur/reservations.html.twig', [
            'trajet' => $trajet,
            'reservations' => $trajet->getReservations(),
        ]);
    }


}
