<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Post;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // Admin user
        $admin = new User();
        $admin->setUsername('admin');
        $admin->setEmail('admin@example.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'admin123');
        $admin->setPassword($hashedPassword);
        $manager->persist($admin);

        $users = [
            ['username' => 'john_doe', 'email' => 'john@example.com', 'password' => 'password123'],
            ['username' => 'marie_code', 'email' => 'marie@example.com', 'password' => 'password123'],
            ['username' => 'alex_tech', 'email' => 'alex@example.com', 'password' => 'password123'],
            ['username' => 'sophie_dev', 'email' => 'sophie@example.com', 'password' => 'password123'],
        ];

        $createdUsers = [];
        foreach ($users as $userData) {
            $user = new User();
            $user->setUsername($userData['username']);
            $user->setEmail($userData['email']);
            $user->setRoles(['ROLE_USER']);
            $hashedPassword = $this->passwordHasher->hashPassword($user, $userData['password']);
            $user->setPassword($hashedPassword);

            $manager->persist($user);
            $createdUsers[$userData['username']] = $user;
        }

        $posts = [
            ['content' => 'Bienvenue sur SymfoConnect ! 🎉', 'author' => 'john_doe'],
            ['content' => 'Les meilleures pratiques Frontend 💻', 'author' => 'marie_code'],
            ['content' => 'Docker et Kubernetes en 2026 🐳', 'author' => 'alex_tech'],
            ['content' => 'Symfony 7 est sorti ! 🚀', 'author' => 'sophie_dev'],
        ];

        foreach ($posts as $postData) {
            $post = new Post();
            $post->setContent($postData['content']);
            $post->setAuthor($createdUsers[$postData['author']]);
            $manager->persist($post);
        }

        // Add follows
        $createdUsers['john_doe']->addFollowing($createdUsers['marie_code']);
        $createdUsers['john_doe']->addFollowing($createdUsers['alex_tech']);
        $createdUsers['marie_code']->addFollowing($createdUsers['alex_tech']);
        $createdUsers['marie_code']->addFollowing($createdUsers['sophie_dev']);
        $createdUsers['alex_tech']->addFollowing($createdUsers['sophie_dev']);

        $manager->flush();
    }
}
