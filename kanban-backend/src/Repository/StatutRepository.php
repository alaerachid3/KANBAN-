<?php

namespace App\Repository;

use App\Entity\Statut;
use App\Entity\Project;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Repository pour l'entité Statut (Colonne Kanban).
 *
 * @extends ServiceEntityRepository<Statut>
 */
class StatutRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Statut::class);
    }

    /**
     * Récupère tous les statuts d'un projet, triés par position.
     * Utilisé pour afficher les colonnes de gauche à droite dans la vue Kanban.
     */
    public function findByProjectOrderedByPosition(Project $project): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.project = :project')
            ->setParameter('project', $project)
            ->orderBy('s.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne la position maximale dans un projet (pour ajouter une nouvelle colonne à la fin).
     */
    public function findMaxPositionInProject(Project $project): int
    {
        $result = $this->createQueryBuilder('s')
            ->select('MAX(s.position)')
            ->andWhere('s.project = :project')
            ->setParameter('project', $project)
            ->getQuery()
            ->getSingleScalarResult();

        return $result !== null ? (int)$result : -1;
    }
}
