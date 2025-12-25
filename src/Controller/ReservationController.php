<?php

namespace App\Controller;

use App\Entity\Project;
use App\Entity\Reservation;
use App\Form\ReservationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ReservationController extends AbstractController
{
    #[Route('/projects/{id}/reserve', name: 'reservation_new')]
    public function new(Project $project, Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $reservation = new Reservation();
        $reservation->setProject($project);
        $reservation->setUser($this->getUser());

        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($reservation);
            $entityManager->flush();

            $this->addFlash('success', 'Reservation request submitted! We will confirm shortly.');

            return $this->redirectToRoute('project_show', ['id' => $project->getId()]);
        }

        return $this->render('reservation/new.html.twig', [
            'project' => $project,
            'reservationForm' => $form->createView(),
        ]);
    }
}

