<?php

namespace App\DataFixtures;

use App\Entity\{Intervention, Machine, Personne, Piece, User};
use App\Factory\{InterventionFactory, MachineFactory, PersonneFactory, PieceFactory};
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        $generateSampleData = $manager->getRepository(Personne::class)->findAll() === [];

        $personnes = $manager->getRepository(Personne::class);
        $nadia = $personnes->findOneBy(['telephone' => '0600000001'])
            ?? new Personne();
        $nadia->setNom('Nadia')->setTelephone('0600000001');
        $karim = $personnes->findOneBy(['telephone' => '0600000002'])
            ?? new Personne();
        $karim->setNom('Karim')->setTelephone('0600000002');
        $manager->persist($nadia);
        $manager->persist($karim);

        $machines = [];
        $machineRepository = $manager->getRepository(Machine::class);
        foreach ([['A12', 'Lenovo', $nadia], ['C19', 'HP', $nadia], ['B07', 'Dell', $karim]] as [$serie, $marque, $p]) {
            $machines[$serie] = $machineRepository->findOneBy(['serie' => $serie]) ?? new Machine();
            $machines[$serie]->setSerie($serie)->setMarque($marque)->setPersonne($p);
            $manager->persist($machines[$serie]);
        }

        $pieces = [];
        $pieceRepository = $manager->getRepository(Piece::class);
        foreach (['Ecran 14 pouces', 'Disque SSD 256 Go', 'Nappe d’écran', 'Batterie 45 Wh'] as $nom) {
            $pieces[$nom] = $pieceRepository->findOneBy(['nom' => $nom]) ?? new Piece();
            $pieces[$nom]->setNom($nom);
            $manager->persist($pieces[$nom]);
        }

        $donnees = [
            ['A12', 'Disque lent', 'clos', ['Disque SSD 256 Go']],
            ['A12', 'Ecran noir', 'recu', ['Ecran 14 pouces', 'Nappe d’écran']],
            ['C19', 'Disque plein', 'clos', ['Disque SSD 256 Go']],
            ['B07', 'Batterie faible', 'clos', ['Batterie 45 Wh']],
            ['C19', 'Clavier bloque', 'en_cours', []],
        ];
        $interventionRepository = $manager->getRepository(Intervention::class);
        foreach ($donnees as [$serie, $description, $statut, $noms]) {
            $intervention = $interventionRepository->findOneBy([
                'machine' => $machines[$serie],
                'description' => $description,
                'statut' => $statut,
            ]) ?? new Intervention();
            $intervention
                ->setMachine($machines[$serie])
                ->setDescription($description)
                ->setStatut($statut);
            foreach ($noms as $nom) {
                $intervention->addPiece($pieces[$nom]);
            }
            $manager->persist($intervention);
        }

        $comptes = [
            ['test@example.com', []],
            ['technicien@example.com', ['ROLE_TECHNICIEN']],
        ];
        $userRepository = $manager->getRepository(User::class);
        foreach ($comptes as [$email, $roles]) {
            $user = $userRepository->findOneBy(['email' => $email]) ?? new User();
            if ($user->getId() === null) {
                $user->setEmail($email)->setRoles($roles);
                $user->setPassword($this->hasher->hashPassword($user, 'password'));
            }
            $manager->persist($user);
        }
        $manager->flush();

        if ($generateSampleData) {
            foreach (PersonneFactory::createMany(5) as $personne) {
                foreach (MachineFactory::createMany(2, ['personne' => $personne]) as $machine) {
                    InterventionFactory::createMany(3, ['machine' => $machine]);
                }
            }
            PieceFactory::createMany(6);
        }
    }
}
