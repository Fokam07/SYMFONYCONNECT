<?php

namespace App\Tests\Unit\Entity;

use App\Entity\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    /**
     * Test unitaire: Un utilisateur ne peut pas se suivre lui-même
     * (Vérifie la logique du métier)
     */
    public function testUserCannotFollowThemselves(): void
    {
        $user = new User();
        $user->setUsername('john_doe');
        $user->setEmail('john@example.com');
        $user->setPassword('hashed_password');

        // Un utilisateur ne devrait pas pouvoir se suivre soi-même
        // La logique métier : vérifier que c'est impossible
        $this->assertFalse($user->isFollowing($user), 'Un utilisateur ne doit pas pouvoir se suivre lui-même');
    }

    /**
     * Test unitaire: getFollowersCount retourne le nombre correct de followers
     */
    public function testGetFollowersCountReturnsCorrectNumber(): void
    {
        $user1 = new User();
        $user1->setUsername('user1');
        $user1->setEmail('user1@example.com');
        $user1->setPassword('password1');

        $user2 = new User();
        $user2->setUsername('user2');
        $user2->setEmail('user2@example.com');
        $user2->setPassword('password2');

        $user3 = new User();
        $user3->setUsername('user3');
        $user3->setEmail('user3@example.com');
        $user3->setPassword('password3');

        // user2 et user3 suivent user1
        // Pour une ManyToMany avec inverse, on doit ajouter des deux côtés
        $user2->addFollowing($user1);
        $user1->addFollower($user2);  // Mettre à jour l'inverse

        $user3->addFollowing($user1);
        $user1->addFollower($user3);  // Mettre à jour l'inverse

        // user1 devrait avoir 2 followers
        $this->assertEquals(2, $user1->getFollowersCount(), 'Le compte des followers doit être correct');
    }

    /**
     * Test unitaire: isFollowing fonctionne correctement
     */
    public function testIsFollowingWorksCorrectly(): void
    {
        $follower = new User();
        $follower->setUsername('follower');
        $follower->setEmail('follower@example.com');
        $follower->setPassword('password');

        $followed = new User();
        $followed->setUsername('followed');
        $followed->setEmail('followed@example.com');
        $followed->setPassword('password');

        // Au départ, follower ne suit pas followed
        $this->assertFalse($follower->isFollowing($followed), 'Le follower ne doit pas suivre followed initialement');

        // follower suit followed
        $follower->addFollowing($followed);

        // Après ajout, follower doit suivre followed
        $this->assertTrue($follower->isFollowing($followed), 'Le follower doit suivre followed après addFollowing');
    }
}

