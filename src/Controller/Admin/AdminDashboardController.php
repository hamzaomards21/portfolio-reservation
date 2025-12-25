<?php

namespace App\Controller\Admin;

use App\Repository\ProjectRepository;
use App\Repository\ReservationRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin')]
class AdminDashboardController extends AbstractController
{
    #[Route('/', name: 'admin_dashboard')]
    public function __invoke(
        UserRepository $userRepository,
        ProjectRepository $projectRepository,
        ReservationRepository $reservationRepository
    ): Response {
        $stats = [
            'users' => $userRepository->count([]),
            'projects' => $projectRepository->count([]),
            'reservations' => $reservationRepository->count([]),
            'pendingReservations' => $reservationRepository->count(['status' => 'pending']),
        ];

        $recentReservations = $reservationRepository->findBy([], ['createdAt' => 'DESC'], 5);

        return $this->render('admin/dashboard.html.twig', [
            'stats' => $stats,
            'recentReservations' => $recentReservations,
        ]);
    }
}

