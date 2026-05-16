<?php

namespace App\Entity;

use App\Repository\ProjectRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Entité Project — Représente un "Tableau" Kanban.
 * Chaque projet appartient à un Utilisateur (chef de projet)
 * et contient plusieurs Statuts (colonnes) triés par position.
 */
#[ORM\Entity(repositoryClass: ProjectRepository::class)]
#[ORM\Table(name: 'project')]
class Project
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private string $titre;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    /** Date de création, initialisée automatiquement au moment de l'instanciation */
    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $date_creation;

    /**
     * Relation ManyToOne : Plusieurs projets → Un utilisateur.
     * La colonne FK dans SQL Server sera "utilisateur_id".
     * ROLE_ADMIN uniquement peut créer/modifier des projets.
     */
    #[ORM\ManyToOne(targetEntity: Utilisateur::class, inversedBy: 'projects')]
    #[ORM\JoinColumn(name: 'utilisateur_id', referencedColumnName: 'id', nullable: false)]
    private Utilisateur $utilisateur;

    /**
     * Relation OneToMany : Un projet → Plusieurs statuts (colonnes).
     * Ordre par 'position' ASC pour l'affichage de gauche à droite.
     * cascade: remove → supprime les statuts si le projet est supprimé.
     */
    #[ORM\OneToMany(
        mappedBy: 'project',
        targetEntity: Statut::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $statuts;

    public function __construct()
    {
        $this->date_creation = new \DateTime(); // Timestamp automatique
        $this->statuts = new ArrayCollection();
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getDateCreation(): \DateTimeInterface
    {
        return $this->date_creation;
    }

    public function getUtilisateur(): Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(Utilisateur $utilisateur): self
    {
        $this->utilisateur = $utilisateur;
        return $this;
    }

    public function getStatuts(): Collection
    {
        return $this->statuts;
    }

    public function addStatut(Statut $statut): self
    {
        if (!$this->statuts->contains($statut)) {
            $this->statuts->add($statut);
            $statut->setProject($this);
        }
        return $this;
    }

    public function removeStatut(Statut $statut): self
    {
        $this->statuts->removeElement($statut);
        return $this;
    }
}
