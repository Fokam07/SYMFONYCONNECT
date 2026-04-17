<?php

namespace App\Controller;

use App\Entity\Notification;
use App\Repository\NotificationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/notifications')]
class NotificationController extends AbstractController
{
    public function __construct(
        private NotificationRepository $notificationRepository,
        private EntityManagerInterface $entityManager,
    ) {}

    #[Route('', name: 'app_notifications')]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();

        $notifications = $this->notificationRepository->findBy(
            ['recipient' => $user],
            ['createdAt' => 'DESC']
        );

        $unreadCount = count(array_filter($notifications, fn($n) => !$n->isRead()));

        return $this->render('notifications/index.html.twig', [
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    #[Route('/{id}/mark-read', name: 'app_notification_mark_read', methods: ['POST'])]
    public function markRead(Notification $notification): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        if ($notification->getRecipient() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $notification->setIsRead(true);
        $this->entityManager->flush();

        return $this->redirectToRoute('app_notifications');
    }

    #[Route('/mark-all-read', name: 'app_notifications_mark_all_read', methods: ['GET'])]
    public function markAllRead(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();

        $notifications = $this->notificationRepository->findBy(['recipient' => $user]);

        foreach ($notifications as $notification) {
            if (!$notification->isRead()) {
                $notification->setIsRead(true);
            }
        }

        $this->entityManager->flush();

        return $this->redirectToRoute('app_notifications');
    }

    #[Route('/{id}/delete', name: 'app_notification_delete', methods: ['POST'])]
    public function delete(Notification $notification): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        if ($notification->getRecipient() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $this->entityManager->remove($notification);
        $this->entityManager->flush();

        $this->addFlash('success', '✓ Notification supprimée');
        return $this->redirectToRoute('app_notifications');
    }
}
