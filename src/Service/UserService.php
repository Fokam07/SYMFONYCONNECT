<?php

namespace App\Service;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class UserService
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Get user by username
     */
    public function getUserByUsername(string $username): ?User
    {
        return $this->entityManager->getRepository(User::class)->findOneBy(['username' => $username]);
    }

    /**
     * Get user by email
     */
    public function getUserByEmail(string $email): ?User
    {
        return $this->entityManager->getRepository(User::class)->findOneBy(['email' => $email]);
    }

    /**
     * Get user by ID
     */
    public function getUserById(int $id): ?User
    {
        return $this->entityManager->getRepository(User::class)->find($id);
    }

    /**
     * Get all users
     */
    public function getAllUsers(int $limit = 50, int $offset = 0)
    {
        return $this->entityManager->getRepository(User::class)
            ->findBy([], ['createdAt' => 'DESC'], $limit, $offset);
    }

    /**
     * Update user
     */
    public function updateUser(User $user): void
    {
        $this->entityManager->flush();
    }
}
