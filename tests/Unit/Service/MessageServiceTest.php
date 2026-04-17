<?php

namespace App\Tests\Unit\Service;

use App\Entity\User;
use App\Entity\Message;
use PHPUnit\Framework\TestCase;

class MessageServiceTest extends TestCase
{
    /**
     * Test unitaire: Un message peut être marqué comme lu
     */
    public function testMessageCanBeMarkedAsRead(): void
    {
        $sender = new User();
        $sender->setUsername('sender');
        $sender->setEmail('sender@example.com');
        $sender->setPassword('password');

        $recipient = new User();
        $recipient->setUsername('recipient');
        $recipient->setEmail('recipient@example.com');
        $recipient->setPassword('password');

        $message = new Message();
        $message->setSender($sender);
        $message->setRecipient($recipient);
        $message->setContent('Hello World!');
        $message->setIsRead(false);

        // Message ne doit pas être lu au départ
        $this->assertFalse($message->isRead());

        // Le marquer comme lu
        $message->setIsRead(true);

        // Message doit être lu maintenant
        $this->assertTrue($message->isRead());
    }

    /**
     * Test unitaire: Les propriétés du message sont correctes
     */
    public function testMessagePropertiesAreCorrect(): void
    {
        $sender = new User();
        $sender->setUsername('sender');
        $sender->setEmail('sender@example.com');
        $sender->setPassword('password');

        $recipient = new User();
        $recipient->setUsername('recipient');
        $recipient->setEmail('recipient@example.com');
        $recipient->setPassword('password');

        $message = new Message();
        $message->setSender($sender);
        $message->setRecipient($recipient);
        $message->setContent('Test message');

        $this->assertEquals($sender, $message->getSender());
        $this->assertEquals($recipient, $message->getRecipient());
        $this->assertEquals('Test message', $message->getContent());
        $this->assertNotNull($message->getCreatedAt());
    }
}
