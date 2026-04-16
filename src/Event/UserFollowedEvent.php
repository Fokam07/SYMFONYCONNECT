<?php

namespace App\Event;

use App\Entity\User;
use Symfony\Contracts\EventDispatcher\Event;

class UserFollowedEvent extends Event
{
    public const NAME = 'user.followed';

    public function __construct(
        private User $followedUser,
        private User $follower
    ) {
    }

    public function getFollowedUser(): User
    {
        return $this->followedUser;
    }

    public function getFollower(): User
    {
        return $this->follower;
    }
}
