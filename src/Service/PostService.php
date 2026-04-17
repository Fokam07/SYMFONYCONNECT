<?php

namespace App\Service;

use App\Entity\Post;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\TagAwareCacheInterface;

class PostService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private CacheInterface $cache,
    ) {
    }

    /**
     * Create a new post
     */
    public function createPost(Post $post, User $author): void
    {
        $post->setAuthor($author);
        $this->entityManager->persist($post);
        $this->entityManager->flush();

        // Invalidate feed cache for all followers
        $this->invalidateFeedCache($author);
    }

    /**
     * Invalidate feed cache for users following the author
     */
    private function invalidateFeedCache(User $author): void
    {
        // Get all users who are following this author
        $followers = $author->getFollowers();
        foreach ($followers as $follower) {
            $cacheKey = 'feed_posts_' . $follower->getId();
            $this->cache->delete($cacheKey);
        }
    }

    /**
     * Get all posts with pagination
     */
    public function getAllPosts(int $limit = 10, int $offset = 0)
    {
        return $this->entityManager->getRepository(Post::class)
            ->findBy([], ['createdAt' => 'DESC'], $limit, $offset);
    }

    /**
     * Get posts by author
     */
    public function getPostsByAuthor(User $author, int $limit = 10, int $offset = 0)
    {
        return $this->entityManager->getRepository(Post::class)
            ->findBy(['author' => $author], ['createdAt' => 'DESC'], $limit, $offset);
    }

    /**
     * Get a post by ID
     */
    public function getPostById(int $id): ?Post
    {
        return $this->entityManager->getRepository(Post::class)->find($id);
    }

    /**
     * Delete a post
     */
    public function deletePost(Post $post): void
    {
        $this->entityManager->remove($post);
        $this->entityManager->flush();
    }

    /**
     * Update a post
     */
    public function updatePost(Post $post): void
    {
        $this->entityManager->flush();
    }
}
