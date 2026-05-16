<?php

namespace App\Controller;

use App\Repository\TacheRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * StatisticsController — Fournit les données agrégées pour les graphiques.
 *
 * Routes exposées :
 *   GET /api/statistics  → Statistiques globales (ROLE_ADMIN uniquement)
 */
#[Route('/api', name: 'api_stats_')]
class StatisticsController extends AbstractController
{
    /**
     * GET /api/statistics
     * Retourne des données agrégées pour les graphiques du Dashboard Admin.
     *
     * Réponse JSON :
     * {
     *   "tasks_by_status": [{ "statut": "En cours", "count": 5 }, ...],
     *   "tasks_by_member": [{ "nom": "Alice", "count": 3 }, ...],
     *   "overdue_count": 2,
     *   "total_tasks": 15,
     *   "unassigned_count": 4
     * }
     */
    #[Route('/statistics', name: 'global', methods: ['GET'])]
    public function globalStats(EntityManagerInterface $em): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN', null, 'Seul un administrateur peut voir les statistiques.');

        // ── 1. Tâches par statut ───────────────────────────────────────
        $tasksByStatus = $em->createQuery(
            'SELECT s.titre AS statut, COUNT(t.id) AS count
             FROM App\Entity\Tache t
             JOIN t.statut s
             GROUP BY s.titre
             ORDER BY count DESC'
        )->getResult();

        // ── 2. Tâches par membre assigné ───────────────────────────────
        $tasksByMember = $em->createQuery(
            'SELECT u.nom AS nom, COUNT(t.id) AS count
             FROM App\Entity\Tache t
             JOIN t.assignee u
             GROUP BY u.nom
             ORDER BY count DESC'
        )->getResult();

        // ── 3. Tâches en retard (date_limite < maintenant) ─────────────
        $overdueCount = $em->createQuery(
            'SELECT COUNT(t.id)
             FROM App\Entity\Tache t
             WHERE t.date_limite IS NOT NULL AND t.date_limite < :now'
        )->setParameter('now', new \DateTime())->getSingleScalarResult();

        // ── 4. Total des tâches ────────────────────────────────────────
        $totalTasks = $em->createQuery(
            'SELECT COUNT(t.id) FROM App\Entity\Tache t'
        )->getSingleScalarResult();

        // ── 5. Tâches non assignées ────────────────────────────────────
        $unassignedCount = $em->createQuery(
            'SELECT COUNT(t.id) FROM App\Entity\Tache t WHERE t.assignee IS NULL'
        )->getSingleScalarResult();

        return $this->json([
            'tasks_by_status'  => $tasksByStatus,
            'tasks_by_member'  => $tasksByMember,
            'overdue_count'    => (int) $overdueCount,
            'total_tasks'      => (int) $totalTasks,
            'unassigned_count' => (int) $unassignedCount,
        ]);
    }
}
