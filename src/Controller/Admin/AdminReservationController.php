<?php

namespace App\Controller\Admin;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/reservations')]
class AdminReservationController extends AbstractController
{
    #[Route('/', name: 'admin_reservation_index')]
    public function index(Request $request, ReservationRepository $reservationRepository): Response
    {
        $status = $request->query->get('status');
        $criteria = [];

        if (in_array($status, [
            Reservation::STATUS_PENDING,
            Reservation::STATUS_APPROVED,
            Reservation::STATUS_CANCELLED,
        ], true)) {
            $criteria['status'] = $status;
        } else {
            $status = null;
        }

        $reservations = $reservationRepository->findBy($criteria, ['createdAt' => 'DESC']);

        return $this->render('admin/reservation/index.html.twig', [
            'reservations' => $reservations,
            'activeStatus' => $status,
        ]);
    }

    #[Route('/{id}/approve', name: 'admin_reservation_approve', methods: ['POST'])]
    public function approve(Reservation $reservation, Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->handleStatusChange($reservation, Reservation::STATUS_APPROVED, $request, $entityManager);

        return $this->redirectToRoute('admin_reservation_index');
    }

    #[Route('/{id}/cancel', name: 'admin_reservation_cancel', methods: ['POST'])]
    public function cancel(Reservation $reservation, Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->handleStatusChange($reservation, Reservation::STATUS_CANCELLED, $request, $entityManager);

        return $this->redirectToRoute('admin_reservation_index');
    }

    private function handleStatusChange(Reservation $reservation, string $status, Request $request, EntityManagerInterface $entityManager): void
    {
        if (!$this->isCsrfTokenValid('reservation_status_' . $reservation->getId(), (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Invalid CSRF token.');

            return;
        }

        $reservation->setStatus($status);
        $entityManager->flush();

        $this->addFlash('success', sprintf('Reservation marked as %s.', $status));
    }
}

