<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Post;
use App\Service\FollowService;
use App\Service\LikeService;
use App\Service\PostService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;

class ActionController extends AbstractController
{
    public function __construct(
        private FollowService $followService,
        private LikeService $likeService,
        private PostService $postService,
        private EntityManagerInterface $entityManager
    ) {
    }

    #[Route('/follow/{id}', name: 'app_follow', methods: ['POST'])]
    public function follow(User $user): RedirectResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        try {
            $this->followService->follow($this->getUser(), $user);
            $this->addFlash('success', '✅ Vous suivez maintenant ' . $user->getUsername());
        } catch (\LogicException $e) {
            $this->addFlash('error', '❌ ' . $e->getMessage());
        }

        return $this->redirectToRoute('app_profile', ['username' => $user->getUsername()]);
    }

    #[Route('/unfollow/{id}', name: 'app_unfollow', methods: ['POST'])]
    public function unfollow(User $user): RedirectResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $this->followService->unfollow($this->getUser(), $user);
        $this->addFlash('success', '✅ Vous ne suivez plus ' . $user->getUsername());

        return $this->redirectToRoute('app_profile', ['username' => $user->getUsername()]);
    }

    #[Route('/post/{id}/like', name: 'app_post_like', methods: ['POST'])]
    public function likePost(Post $post): RedirectResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $this->likeService->like($post, $this->getUser());
        $this->addFlash('success', '❤️ Post liké');

        return $this->redirectToRoute('app_home');
    }

    #[Route('/post/{id}/unlike', name: 'app_post_unlike', methods: ['POST'])]
    public function unlikePost(Post $post): RedirectResponse
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $this->likeService->unlike($post, $this->getUser());
        $this->addFlash('success', '💔 Like retiré');

        return $this->redirectToRoute('app_home');
    }

    #[Route('/post/{id}/delete', name: 'app_post_delete', methods: ['POST'])]
    public function deletePost(Post $post, Request $request): RedirectResponse
    {
        $this->denyAccessUnlessGranted('delete', $post);

        if ($this->isCsrfTokenValid('delete_post_' . $post->getId(), $request->request->get('_token'))) {
            $this->postService->deletePost($post);
            $this->addFlash('success', '🗑️ Post supprimé');
        }

        return $this->redirectToRoute('app_home');
    }
}
