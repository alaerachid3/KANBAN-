<?php

namespace App\Controller;

use App\Entity\Project;
use App\Entity\Statut;
use App\Repository\ProjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * ProjectController — API REST pour la gestion des Projets (Tableaux Kanban).
 *
 * Toutes les routes sont préfixées par /api/projects (voir #[Route] ci-dessous).
 * Toutes les routes sont protégées par JWT (voir security.yaml).
 *
 * Routes exposées :
 *   GET    /api/projects         → Liste les projets de l'utilisateur connecté
 *   POST   /api/projects         → Crée un nouveau projet (ROLE_ADMIN)
 *   GET    /api/projects/{id}    → Détail d'un projet avec ses statuts et tâches
 *   PUT    /api/projects/{id}    → Modifie un projet (ROLE_ADMIN)
 *   DELETE /api/projects/{id}    → Supprime un projet (ROLE_ADMIN)
 */
#[Route('/api/projects', name: 'api_projects_')]
class ProjectController extends AbstractController
{
    /**
     * GET /api/projects
     * Retourne la liste de tous les projets de l'utilisateur connecté.
     */
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(ProjectRepository $projectRepo): JsonResponse
    {
        $user = $this->getUser();

        // Si l'utilisateur est admin, il voit TOUS les projets
        if ($this->isGranted('ROLE_ADMIN')) {
            $projects = $projectRepo->findAll();
        } else {
            // Sinon, il ne voit que ses propres projets
            $projects = $projectRepo->findByUtilisateur($user);
        }

        // Sérialisation manuelle pour contrôler exactement ce qu'on renvoie
        $data = array_map(fn(Project $p) => [
            'id'            => $p->getId(),
            'titre'         => $p->getTitre(),
            'description'   => $p->getDescription(),
            'date_creation' => $p->getDateCreation()->format('Y-m-d H:i:s'),
        ], $projects);

        return $this->json($data);
    }

    /**
     * POST /api/projects
     * Crée un nouveau projet avec des colonnes par défaut.
     * Réservé aux utilisateurs ayant ROLE_ADMIN.
     *
     * Body JSON attendu :
     * { "titre": "Mon Projet", "description": "Description optionnelle" }
     */
    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        // Vérification du rôle admin
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $data = json_decode($request->getContent(), true);

        if (empty($data['titre'])) {
            return $this->json(['error' => 'Le titre est obligatoire.'], Response::HTTP_BAD_REQUEST);
        }

        // Créer le projet
        $project = new Project();
        $project->setTitre($data['titre']);
        $project->setDescription($data['description'] ?? null);
        $project->setUtilisateur($this->getUser());

        // Créer 3 colonnes par défaut pour un démarrage rapide
        $defaultStatuts = ['À faire', 'En cours', 'Terminé'];
        foreach ($defaultStatuts as $index => $titreStatut) {
            $statut = new Statut();
            $statut->setTitre($titreStatut);
            $statut->setPosition($index); // 0, 1, 2
            $statut->setProject($project);
            $em->persist($statut);
        }

        $em->persist($project);
        $em->flush();

        return $this->json([
            'message' => 'Projet créé avec succès',
            'id'      => $project->getId(),
            'titre'   => $project->getTitre(),
        ], Response::HTTP_CREATED);
    }

    /**
     * GET /api/projects/{id}
     * Retourne le détail complet d'un projet :
     * toutes ses colonnes (statuts) avec toutes les tâches de chaque colonne.
     * C'est cet endpoint que Vue.js appelle pour construire le Kanban.
     */
    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Project $project): JsonResponse
    {
        // Construire la réponse imbriquée : Project > Statuts > Tâches
        // IMPORTANT : inclure TOUS les champs pour que le Kanban les affiche correctement
        $statutsData = [];
        foreach ($project->getStatuts() as $statut) {
            $tachesData = [];
            foreach ($statut->getTaches() as $tache) {
                $tachesData[] = [
                    'id'              => $tache->getId(),
                    'titre'           => $tache->getTitre(),
                    'description'     => $tache->getDescription(),
                    'position'        => $tache->getPosition(),
                    'date_creation'   => $tache->getDateCreation()->format('Y-m-d H:i:s'),
                    'label'           => $tache->getLabel(),
                    'date_limite'     => $tache->getDateLimite() ? $tache->getDateLimite()->format('Y-m-d H:i:s') : null,
                    'note_avancement' => $tache->getNoteAvancement(),
                    'sous_taches'     => $tache->getSousTaches() ?? [],
                    'assignee'        => $tache->getAssignee() ? [
                        'id'  => $tache->getAssignee()->getId(),
                        'nom' => $tache->getAssignee()->getNom(),
                    ] : null,
                ];
            }
            $statutsData[] = [
                'id'       => $statut->getId(),
                'titre'    => $statut->getTitre(),
                'position' => $statut->getPosition(),
                'taches'   => $tachesData,
            ];
        }

        return $this->json([
            'id'            => $project->getId(),
            'titre'         => $project->getTitre(),
            'description'   => $project->getDescription(),
            'date_creation' => $project->getDateCreation()->format('Y-m-d H:i:s'),
            'statuts'       => $statutsData,
        ]);
    }

    /**
     * PUT /api/projects/{id}
     * Modifie le titre et/ou la description d'un projet.
     * Réservé aux utilisateurs ayant ROLE_ADMIN.
     */
    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(Project $project, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $data = json_decode($request->getContent(), true);

        if (!empty($data['titre'])) {
            $project->setTitre($data['titre']);
        }
        if (array_key_exists('description', $data)) {
            $project->setDescription($data['description']);
        }

        $em->flush();

        return $this->json(['message' => 'Projet mis à jour avec succès']);
    }

    /**
     * DELETE /api/projects/{id}
     * Supprime un projet et toutes ses colonnes/tâches en cascade.
     * Réservé aux utilisateurs ayant ROLE_ADMIN.
     */
    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(Project $project, EntityManagerInterface $em): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        // La suppression en cascade est gérée par Doctrine (orphanRemoval: true)
        $em->remove($project);
        $em->flush();

        return $this->json(['message' => 'Projet supprimé avec succès']);
    }
}
