<?php

namespace App\Service;

use App\Entity\Post;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class LikeService
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Like a post
     */
    public function like(Post $post, User $user): void
    {
        if ($post->getLikes()->contains($user)) {
            return; // Already liked
        }

        $post->addLike($user);
        $this->entityManager->flush();
    }

    /**
     * Unlike a post
     */
    public function unlike(Post $post, User $user): void
    {
        if (!$post->getLikes()->contains($user)) {
            return; // Not liked
        }

        $post->removeLike($user);
        $this->entityManager->flush();
    }

    /**
     * Check if user has liked the post
     */
    public function hasLiked(Post $post, User $user): bool
    {
        return $post->getLikes()->contains($user);
    }

    /**
     * Get likes count
     */
    public function getLikesCount(Post $post): int
    {
        return $post->getLikes()->count();
    }
}
