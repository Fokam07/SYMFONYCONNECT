<?php

namespace App\Controller;

use App\Service\PostService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    public function __construct(
        private PostService $postService
    ) {
    }

    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        $posts = $this->postService->getAllPosts(10);

        return $this->render('home/index.html.twig', [
            'posts' => $posts
        ]);
    }
}
