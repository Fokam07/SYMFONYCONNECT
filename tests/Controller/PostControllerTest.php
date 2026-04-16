<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PostControllerTest extends WebTestCase
{
    public function testNewPostPageRequiresAuthentication(): void
    {
        $client = static::createClient();
        $client->request('GET', '/post/nouveau');

        // Should redirect to login since user is not authenticated
        self::assertResponseRedirects('/login');
    }

    public function testNewPostPageRequiresRoleUser(): void
    {
        $client = static::createClient();

        // Test without authentication should redirect to login
        $client->request('GET', '/post/nouveau');
        self::assertResponseRedirects('/login');
    }
}
