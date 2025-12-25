<?php

namespace App\Controller;

use App\Repository\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ProjectRepository $projectRepository): Response
    {
        try {
            $projects = $projectRepository->findBy([], ['createdAt' => 'DESC']);
            $dbError = null;
        } catch (\Throwable $e) {
            // En dev on expose un message court ; en prod loggez et montrez un message générique
            $projects = [];
            $dbError = 'Erreur de connexion à la base de données : ' . $e->getMessage();
        }

        // Ajout des valeurs par défaut pour le template
        $heroTitle = 'My Portfolio';
        $heroSubtitle = 'Selected projects and highlights.';

        return $this->render('home/index.html.twig', [
            'projects' => $projects,
            'db_error' => $dbError,
            'heroTitle' => $heroTitle,
            'heroSubtitle' => $heroSubtitle,
        ]);
    }
}
