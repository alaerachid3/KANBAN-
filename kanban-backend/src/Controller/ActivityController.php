<?php

namespace App\Controller;

use App\Entity\Project;
use App\Repository\ActivityLogRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/projects', name: 'api_activities_')]
class ActivityController extends AbstractController
{
    /**
     * GET /api/projects/{id}/activities
     * Retourne l'historique d'un projet.
     */
    #[Route('/{id}/activities', name: 'list', methods: ['GET'])]
    public function list(Project $project, ActivityLogRepository $activityRepo): JsonResponse
    {
        $activities = $activityRepo->findByProjectOrdered($project);

        $data = array_map(fn($a) => [
            'id' => $a->getId(),
            'action' => $a->getAction(),
            'details' => $a->getDetails(),
            'date_creation' => $a->getDateCreation()->format('Y-m-d H:i:s'),
            'utilisateur' => $a->getUtilisateur() ? [
                'id' => $a->getUtilisateur()->getId(),
                'nom' => $a->getUtilisateur()->getNom()
            ] : null
        ], $activities);

        return $this->json($data);
    }
}
