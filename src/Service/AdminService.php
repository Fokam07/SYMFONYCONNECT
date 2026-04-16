<?php

namespace App\Service;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class AdminService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserService $userService
    ) {
    }

    /**
     * Get all users
     */
    public function getAllUsers(int $limit = 50, int $offset = 0)
    {
        return $this->userService->getAllUsers($limit, $offset);
    }

    /**
     * Get user by ID
     */
    public function getUserById(int $id): ?User
    {
        return $this->userService->getUserById($id);
    }

    /**
     * Promote user to admin
     */
    public function promoteUserToAdmin(User $user): void
    {
        $roles = $user->getRoles();
        if (!in_array('ROLE_ADMIN', $roles)) {
            $roles[] = 'ROLE_ADMIN';
            $user->setRoles($roles);
            $this->userService->updateUser($user);
        }
    }

    /**
     * Demote admin to user
     */
    public function demoteAdminToUser(User $user): void
    {
        $roles = array_filter($user->getRoles(), fn($role) => $role !== 'ROLE_ADMIN');
        $user->setRoles(array_values($roles));
        $this->userService->updateUser($user);
    }

    /**
     * Delete user
     */
    public function deleteUser(User $user): void
    {
        $this->entityManager->remove($user);
        $this->entityManager->flush();
    }

    /**
     * Get statistics
     */
    public function getStatistics(): array
    {
        $userCount = $this->entityManager->getRepository(User::class)->count([]);

        return [
            'total_users' => $userCount,
        ];
    }
}
