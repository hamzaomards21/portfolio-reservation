<?php

namespace App\DataFixtures;

use App\Entity\Project;
use App\Entity\Reservation;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = $this->createUser('admin@portfolio.test', 'admin12345', ['ROLE_ADMIN']);
        $user1 = $this->createUser('alice@portfolio.test', 'password123');
        $user2 = $this->createUser('marc@portfolio.test', 'password123');

        $manager->persist($admin);
        $manager->persist($user1);
        $manager->persist($user2);

        $projectsData = [
            [
                'title' => 'Brand Identity Suite',
                'description' => 'A comprehensive branding package including logo exploration, typography system, and social media toolkit.',
                'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1000&q=80',
            ],
            [
                'title' => 'Product Photography Sprint',
                'description' => 'High-end studio shoot for lifestyle and catalog-ready visuals covering 20+ products.',
                'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1000&q=80',
            ],
            [
                'title' => 'Interactive Portfolio Website',
                'description' => 'Custom-built portfolio experience with CMS integration, animations, and booking workflow.',
                'image' => 'https://images.unsplash.com/photo-1489515217757-5fd1be406fef?auto=format&fit=crop&w=1000&q=80',
            ],
        ];

        $projects = [];

        foreach ($projectsData as $index => $data) {
            $project = new Project();
            $project->setTitle($data['title']);
            $project->setDescription($data['description']);
            $project->setImage($data['image']);
            $project->setCreatedAt(new \DateTimeImmutable(sprintf('-%d days', (3 - $index) * 10)));

            $manager->persist($project);
            $projects[] = $project;
        }

        $reservations = [
            [$projects[0], $user1, Reservation::STATUS_PENDING, '+5 days'],
            [$projects[1], $user2, Reservation::STATUS_APPROVED, '+7 days'],
            [$projects[2], $user1, Reservation::STATUS_CANCELLED, '+10 days'],
        ];

        foreach ($reservations as [$project, $user, $status, $relativeDate]) {
            $reservation = new Reservation();
            $reservation->setProject($project);
            $reservation->setUser($user);
            $reservation->setDate(new \DateTimeImmutable($relativeDate));
            $reservation->setMessage('Looking forward to collaborating on this project.');
            $reservation->setStatus($status);

            $manager->persist($reservation);
        }

        $manager->flush();
    }

    private function createUser(string $email, string $plainPassword, array $roles = ['ROLE_USER']): User
    {
        $user = new User();
        $user->setEmail($email);
        $user->setRoles($roles);
        $user->setPassword($this->passwordHasher->hashPassword($user, $plainPassword));

        return $user;
    }
}
