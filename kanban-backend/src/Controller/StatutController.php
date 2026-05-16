<?php

namespace App\Controller;

use App\Entity\Statut;
use App\Repository\ProjectRepository;
use App\Repository\StatutRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * StatutController — API REST pour la gestion des Statuts (Colonnes Kanban).
 *
 * Routes exposées :
 *   GET    /api/statuts?project_id={id}  → Liste les colonnes d'un projet
 *   POST   /api/statuts                  → Crée une nouvelle colonne (ROLE_ADMIN)
 *   PUT    /api/statuts/{id}             → Modifie une colonne (ROLE_ADMIN)
 *   DELETE /api/statuts/{id}             → Supprime une colonne (ROLE_ADMIN)
 */
#[Route('/api/statuts', name: 'api_statuts_')]
class StatutController extends AbstractController
{
    /**
     * GET /api/statuts?project_id={id}
     * Retourne les colonnes d'un projet, triées par position.
     */
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(Request $request, ProjectRepository $projectRepo, StatutRepository $statutRepo): JsonResponse
    {
        $projectId = $request->query->get('project_id');

        if (!$projectId) {
            return $this->json(['error' => 'Le paramètre project_id est requis.'], Response::HTTP_BAD_REQUEST);
        }

        $project = $projectRepo->find($projectId);
        if (!$project) {
            return $this->json(['error' => 'Projet introuvable.'], Response::HTTP_NOT_FOUND);
        }

        $statuts = $statutRepo->findByProjectOrderedByPosition($project);

        $data = array_map(fn(Statut $s) => [
            'id'         => $s->getId(),
            'titre'      => $s->getTitre(),
            'position'   => $s->getPosition(),
            'project_id' => $s->getProject()->getId(),
        ], $statuts);

        return $this->json($data);
    }

    /**
     * POST /api/statuts
     * Crée une nouvelle colonne à la fin du projet.
     * Réservé aux ROLE_ADMIN.
     *
     * Body JSON attendu :
     * { "titre": "En révision", "project_id": 1 }
     */
    #[Route('', name: 'create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        ProjectRepository $projectRepo,
        StatutRepository $statutRepo
    ): JsonResponse {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $data = json_decode($request->getContent(), true);

        if (empty($data['titre']) || empty($data['project_id'])) {
            return $this->json(['error' => 'Les champs titre et project_id sont obligatoires.'], Response::HTTP_BAD_REQUEST);
        }

        $project = $projectRepo->find($data['project_id']);
        if (!$project) {
            return $this->json(['error' => 'Projet introuvable.'], Response::HTTP_NOT_FOUND);
        }

        // Calculer la position de la nouvelle colonne (toujours à la fin)
        $maxPosition = $statutRepo->findMaxPositionInProject($project);

        $statut = new Statut();
        $statut->setTitre($data['titre']);
        $statut->setPosition($maxPosition + 1); // Ajoute à la fin
        $statut->setProject($project);

        $em->persist($statut);
        $em->flush();

        return $this->json([
            'message'  => 'Colonne créée avec succès',
            'id'       => $statut->getId(),
            'titre'    => $statut->getTitre(),
            'position' => $statut->getPosition(),
        ], Response::HTTP_CREATED);
    }

    /**
     * PUT /api/statuts/{id}
     * Modifie le titre ou la position d'une colonne.
     * Réservé aux ROLE_ADMIN.
     */
    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(Statut $statut, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $data = json_decode($request->getContent(), true);

        if (!empty($data['titre'])) {
            $statut->setTitre($data['titre']);
        }
        if (isset($data['position'])) {
            $statut->setPosition((int)$data['position']);
        }

        $em->flush();

        return $this->json(['message' => 'Colonne mise à jour avec succès']);
    }

    /**
     * DELETE /api/statuts/{id}
     * Supprime une colonne et toutes ses tâches (cascade).
     * Réservé aux ROLE_ADMIN.
     */
    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(Statut $statut, EntityManagerInterface $em): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $em->remove($statut);
        $em->flush();

        return $this->json(['message' => 'Colonne supprimée avec succès']);
    }
}
