<?php

namespace App\Controller;

use App\Entity\Project;
use App\Repository\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/projects')]
class ProjectController extends AbstractController
{
    #[Route('/', name: 'project_index')]
    public function index(ProjectRepository $projectRepository): Response
    {
        try {
            $projects = $projectRepository->findBy([], ['createdAt' => 'DESC']);
            $dbError = null;
        } catch (\Throwable $e) {
            $projects = [];
            $dbError = 'Erreur de connexion à la base de données : ' . $e->getMessage();
        }

        return $this->render('project/index.html.twig', [
            'projects' => $projects,
            'db_error' => $dbError,
        ]);
    }

    #[Route('/{id}', name: 'project_show')]
    public function show(Project $project): Response
    {
        return $this->render('project/show.html.twig', [
            'project' => $project,
        ]);
    }
}

