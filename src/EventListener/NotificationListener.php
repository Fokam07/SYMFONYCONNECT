<?php

namespace App\EventListener;

use App\Entity\Notification;
use App\Event\UserFollowedEvent;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: 'user.followed')]
class NotificationListener
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    public function __invoke(UserFollowedEvent $event): void
    {
        $notification = new Notification();
        $notification->setRecipient($event->getFollowedUser());
        $notification->setActor($event->getFollower());
        $notification->setType('follow');
        $notification->setContent($event->getFollower()->getUsername() . ' vous suit maintenant');

        $this->entityManager->persist($notification);
        $this->entityManager->flush();
    }
}
