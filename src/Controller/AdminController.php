<?php

namespace App\Controller;

use App\Service\AdminService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
class AdminController extends AbstractController
{
    public function __construct(
        private AdminService $adminService
    ) {
    }

    #[Route('', name: 'app_admin_dashboard')]
    public function dashboard(): Response
    {
        $users = $this->adminService->getAllUsers();
        $stats = $this->adminService->getStatistics();

        return $this->render('admin/dashboard.html.twig', [
            'users' => $users,
            'stats' => $stats,
        ]);
    }
}
