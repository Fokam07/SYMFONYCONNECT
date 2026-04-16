<?php

namespace App\Service;

use App\Entity\User;
use App\Entity\Notification;
use Doctrine\ORM\EntityManagerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use App\Event\UserFollowedEvent;

class FollowService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private EventDispatcherInterface $eventDispatcher
    ) {
    }

    /**
     * Follow a user
     */
    public function follow(User $follower, User $followedUser): void
    {
        if ($follower === $followedUser) {
            throw new \LogicException('Un utilisateur ne peut pas se suivre lui-même');
        }

        if ($follower->isFollowing($followedUser)) {
            return; // Already following
        }

        $follower->addFollowing($followedUser);
        $this->entityManager->flush();

        // Dispatch event for notification
        $event = new UserFollowedEvent($followedUser, $follower);
        $this->eventDispatcher->dispatch($event);
    }

    /**
     * Unfollow a user
     */
    public function unfollow(User $follower, User $followedUser): void
    {
        if (!$follower->isFollowing($followedUser)) {
            return; // Not following
        }

        $follower->removeFollowing($followedUser);
        $this->entityManager->flush();
    }

    /**
     * Check if follower follows followedUser
     */
    public function isFollowing(User $follower, User $followedUser): bool
    {
        return $follower->isFollowing($followedUser);
    }
}
