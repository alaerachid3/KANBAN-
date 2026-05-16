<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Entité Utilisateur — Représente un membre de l'application Kanban.
 * Implémente UserInterface pour l'intégration avec le système de sécurité Symfony.
 * L'email est utilisé comme identifiant principal (username).
 */
#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[ORM\Table(name: 'utilisateur')]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private string $nom;

    /** L'email sert d'identifiant unique (username) pour la connexion JWT */
    #[ORM\Column(type: 'string', length: 255, unique: true)]
    private string $email;

    /** Mot de passe hashé (bcrypt via Symfony PasswordHasher) */
    #[ORM\Column(type: 'string', length: 255)]
    private string $mot_de_passe;

    /**
     * Rôles stockés en JSON dans la BDD.
     * Valeurs possibles : ['ROLE_USER'] ou ['ROLE_ADMIN']
     */
    #[ORM\Column(type: 'json')]
    private array $roles = [];

    /** Un utilisateur peut posséder plusieurs projets (relation inverse) */
    #[ORM\OneToMany(mappedBy: 'utilisateur', targetEntity: Project::class, cascade: ['persist', 'remove'])]
    private Collection $projects;

    public function __construct()
    {
        $this->projects = new ArrayCollection();
    }

    // ================================================================
    // Implémentation de UserInterface (requis par Symfony Security)
    // ================================================================

    /**
     * Retourne l'identifiant unique de l'utilisateur (l'email).
     * Utilisé par le système JWT pour créer/valider les tokens.
     */
    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    /**
     * Retourne les rôles de l'utilisateur.
     * ROLE_USER est toujours ajouté automatiquement (héritage de rôle).
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER'; // Garantie : tout utilisateur a au moins ROLE_USER
        return array_unique($roles);
    }

    /**
     * Retourne le mot de passe hashé (implémentation de PasswordAuthenticatedUserInterface).
     */
    public function getPassword(): string
    {
        return $this->mot_de_passe;
    }

    /**
     * Efface les données sensibles temporaires (ex: mot de passe en clair).
     * Appelé par Symfony après l'authentification.
     */
    public function eraseCredentials(): void
    {
        // Rien à effacer ici car on ne stocke pas le mot de passe en clair
    }

    // ================================================================
    // Getters & Setters
    // ================================================================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getMotDePasse(): string
    {
        return $this->mot_de_passe;
    }

    public function setMotDePasse(string $mot_de_passe): self
    {
        $this->mot_de_passe = $mot_de_passe;
        return $this;
    }

    public function setRoles(array $roles): self
    {
        $this->roles = $roles;
        return $this;
    }

    public function getProjects(): Collection
    {
        return $this->projects;
    }
}
