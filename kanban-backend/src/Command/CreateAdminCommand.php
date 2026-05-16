<?php

namespace App\Command;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Commande pour créer l'administrateur unique de l'application.
 *
 * Usage : php bin/console app:create-admin
 *
 * Cette commande vérifie qu'aucun admin n'existe déjà avant de créer.
 * Un seul compte ROLE_ADMIN est autorisé dans l'application.
 */
#[AsCommand(
    name: 'app:create-admin',
    description: 'Crée le compte administrateur unique de KanbanApp',
)]
class CreateAdminCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UtilisateurRepository $utilisateurRepo,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title('🔐 Création du compte Administrateur KanbanApp');

        // ── Vérifier si un admin existe déjà ─────────────────────────
        $existingAdmins = $this->utilisateurRepo->findAdmins();

        if (count($existingAdmins) > 0) {
            $io->error([
                'Un compte administrateur existe déjà !',
                'Email : ' . $existingAdmins[0]->getEmail(),
                'Un seul admin est autorisé. Opération annulée.',
            ]);
            return Command::FAILURE;
        }

        // ── Collecter les informations ────────────────────────────────
        $nom   = $io->ask('Nom complet de l\'administrateur', 'Admin');
        $email = $io->ask('Email de l\'administrateur', 'admin@kanbanapp.fr');

        // Vérifier si l'email est déjà pris
        if ($this->utilisateurRepo->findByEmail($email)) {
            $io->error('Cet email est déjà utilisé par un autre compte.');
            return Command::FAILURE;
        }

        $motDePasse = $io->askHidden('Mot de passe (min. 6 caractères)');

        if (strlen($motDePasse) < 6) {
            $io->error('Le mot de passe doit contenir au moins 6 caractères.');
            return Command::FAILURE;
        }

        // ── Créer l'administrateur ────────────────────────────────────
        $admin = new Utilisateur();
        $admin->setNom($nom);
        $admin->setEmail($email);
        $admin->setRoles(['ROLE_ADMIN']);

        $hashedPassword = $this->passwordHasher->hashPassword($admin, $motDePasse);
        $admin->setMotDePasse($hashedPassword);

        $this->em->persist($admin);
        $this->em->flush();

        $io->success([
            '✅ Administrateur créé avec succès !',
            'Nom   : ' . $nom,
            'Email : ' . $email,
            'Rôle  : ROLE_ADMIN',
        ]);

        return Command::SUCCESS;
    }
}
