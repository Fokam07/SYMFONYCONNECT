<?php

namespace App\Controller;

use App\Entity\User;
use App\Service\UserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProfileController extends AbstractController
{
    public function __construct(
        private UserService $userService
    ) {
    }

    #[Route('/profil/{username}', name: 'app_profile')]
    public function index(string $username): Response
    {
        $user = $this->userService->getUserByUsername($username);

        if (!$user) {
            throw $this->createNotFoundException('Utilisateur introuvable');
        }

        return $this->render('profile/index.html.twig', [
            'user' => $user,
            'posts' => $user->getPosts()
        ]);
    }

    #[Route('/profil/{username}/bio', name: 'app_profile_edit_bio', methods: ['POST'])]
    public function editBio(string $username, Request $request, UserService $userService): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $user = $userService->getUserByUsername($username);
        if (!$user) {
            throw $this->createNotFoundException('Utilisateur introuvable');
        }

        /** @var User $currentUser */
        $currentUser = $this->getUser();

        // Only the user can edit their own bio
        if ($currentUser->getId() !== $user->getId()) {
            throw $this->createAccessDeniedException();
        }

        $bio = $request->request->get('bio', '');
        $bio = substr($bio, 0, 500); // Limiter à 500 caractères

        $user->setBio($bio ?: null);
        $userService->updateUser($user);

        $this->addFlash('success', '✅ Bio mise à jour');

        return $this->redirectToRoute('app_profile', ['username' => $user->getUsername()]);
    }
}
