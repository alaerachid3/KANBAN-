<?php

namespace App\Repository;

use App\Entity\Tache;
use App\Entity\Statut;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Repository pour l'entité Tache (Carte Kanban).
 *
 * @extends ServiceEntityRepository<Tache>
 */
class TacheRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tache::class);
    }

    /**
     * Récupère toutes les tâches d'un statut, triées par position.
     * Utilisé pour afficher les cartes dans une colonne.
     */
    public function findByStatutOrderedByPosition(Statut $statut): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.statut = :statut')
            ->setParameter('statut', $statut)
            ->orderBy('t.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne la position maximale dans un statut (pour ajouter une tâche à la fin).
     */
    public function findMaxPositionInStatut(Statut $statut): int
    {
        $result = $this->createQueryBuilder('t')
            ->select('MAX(t.position)')
            ->andWhere('t.statut = :statut')
            ->setParameter('statut', $statut)
            ->getQuery()
            ->getSingleScalarResult();

        return $result !== null ? (int)$result : -1;
    }
}
