<?php

namespace App\Repository;

use App\Entity\Post;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Post>
 */
class PostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Post::class);
    }

    /**
     * Find posts from followed users with eager loading of relationships
     * @param User[] $followedUsers
     * @return Post[]
     */
    public function findPostsFromFollowedUsers(array $followedUsers): array
    {
        if (empty($followedUsers)) {
            return [];
        }

        return $this->createQueryBuilder('p')
            ->leftJoin('p.likes', 'l')
            ->leftJoin('p.author', 'a')
            ->addSelect('l')
            ->addSelect('a')
            ->where('p.author IN (:authors)')
            ->setParameter('authors', $followedUsers)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}

