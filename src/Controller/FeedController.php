<?php

namespace App\Controller;

use App\Entity\User;
use App\Service\PostService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FeedController extends AbstractController
{
    public function __construct(
        private PostService $postService
    ) {
    }

    #[Route('/feed', name: 'app_feed')]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        /** @var User $user */
        $user = $this->getUser();
        $following = $user->getFollowing();

        if ($following->isEmpty()) {
            return $this->render('feed/index.html.twig', [
                'posts' => [],
                'hasFollowing' => false
            ]);
        }

        // Get posts from followed users
        $posts = [];
        foreach ($following as $followedUser) {
            $userPosts = $followedUser->getPosts();
            foreach ($userPosts as $post) {
                $posts[] = $post;
            }
        }

        // Sort by date descending
        usort($posts, function($a, $b) {
            return $b->getCreatedAt() <=> $a->getCreatedAt();
        });

        return $this->render('feed/index.html.twig', [
            'posts' => $posts,
            'hasFollowing' => true
        ]);
    }
}

