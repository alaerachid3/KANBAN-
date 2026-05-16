<?php

namespace App\Entity;

use App\Repository\StatutRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Entité Statut — Représente une "Colonne" dans le tableau Kanban.
 * Exemples de titres : "À faire", "En cours", "Terminé", "En révision".
 * Le champ 'position' définit l'ordre d'affichage de gauche à droite.
 */
#[ORM\Entity(repositoryClass: StatutRepository::class)]
#[ORM\Table(name: 'statut')]
class Statut
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    /** Nom de la colonne affiché dans l'interface Kanban */
    #[ORM\Column(type: 'string', length: 255)]
    private string $titre;

    /**
     * Position de la colonne dans le tableau (0 = la plus à gauche).
     * Permet à l'admin de réordonner les colonnes.
     */
    #[ORM\Column(type: 'integer')]
    private int $position;

    /**
     * Relation ManyToOne : Plusieurs statuts → Un projet.
     * FK : project_id dans la table SQL Server.
     */
    #[ORM\ManyToOne(targetEntity: Project::class, inversedBy: 'statuts')]
    #[ORM\JoinColumn(name: 'project_id', referencedColumnName: 'id', nullable: false)]
    private Project $project;

    /**
     * Relation OneToMany : Un statut → Plusieurs tâches (cartes).
     * Ordre par 'position' ASC pour l'affichage vertical des cartes.
     * cascade: remove → supprime les tâches si le statut est supprimé.
     */
    #[ORM\OneToMany(
        mappedBy: 'statut',
        targetEntity: Tache::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $taches;

    public function __construct()
    {
        $this->taches = new ArrayCollection();
    }

    // ================================================================
    // Getters & Setters
    // ================================================================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): self
    {
        $this->titre = $titre;
        return $this;
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function setPosition(int $position): self
    {
        $this->position = $position;
        return $this;
    }

    public function getProject(): Project
    {
        return $this->project;
    }

    public function setProject(Project $project): self
    {
        $this->project = $project;
        return $this;
    }

    public function getTaches(): Collection
    {
        return $this->taches;
    }

    public function addTache(Tache $tache): self
    {
        if (!$this->taches->contains($tache)) {
            $this->taches->add($tache);
            $tache->setStatut($this);
        }
        return $this;
    }

    public function removeTache(Tache $tache): self
    {
        $this->taches->removeElement($tache);
        return $this;
    }
}
