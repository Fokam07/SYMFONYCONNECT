<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\PostRepository;
use App\Service\PostService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class FeedController extends AbstractController
{
    public function __construct(
        private PostRepository $postRepository,
        private PostService $postService,
        private CacheInterface $cache,
    ) {
    }

    #[Route('/feed', name: 'app_feed')]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        /** @var User $user */
        $user = $this->getUser();
        $cacheKey = 'feed_posts_' . $user->getId();

        // Get posts from cache or fetch if expired (5 minute TTL)
        $posts = $this->cache->get($cacheKey, function (ItemInterface $item) use ($user) {
            $item->expiresAfter(300); // 5 minutes

            $following = $user->getFollowing();

            if ($following->isEmpty()) {
                return [];
            }

            // Get posts from followed users with eager loading
            return $this->postRepository->findPostsFromFollowedUsers($following->toArray());
        });

        return $this->render('feed/index.html.twig', [
            'posts' => $posts,
            'hasFollowing' => !empty($posts)
        ]);
    }
}

