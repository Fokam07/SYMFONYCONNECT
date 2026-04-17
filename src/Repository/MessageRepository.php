<?php

namespace App\Repository;

use App\Entity\Message;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Message>
 */
class MessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Message::class);
    }

    /**
     * Get all unique conversation participants for a user with their last message
     */
    public function findConversationsWithLastMessage(User $user): array
    {
        $qb = $this->createQueryBuilder('m');

        $messages = $qb
            ->leftJoin('m.sender', 's')
            ->leftJoin('m.recipient', 'r')
            ->addSelect('s', 'r')
            ->where('m.sender = :user OR m.recipient = :user')
            ->setParameter('user', $user)
            ->orderBy('m.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        // Group conversations by participant
        $conversations = [];
        $seenUsers = [];

        foreach ($messages as $message) {
            $otherUser = $message->getSender()->getId() === $user->getId()
                ? $message->getRecipient()
                : $message->getSender();

            if ($otherUser && !isset($seenUsers[$otherUser->getId()])) {
                $unreadCount = (int) $this->createQueryBuilder('m2')
                    ->select('COUNT(m2.id)')
                    ->where('m2.recipient = :recipient AND m2.sender = :sender AND m2.isRead = false')
                    ->setParameter('recipient', $user)
                    ->setParameter('sender', $otherUser)
                    ->getQuery()
                    ->getSingleScalarResult();

                $conversations[] = [
                    'user' => $otherUser,
                    'lastMessage' => $message,
                    'unreadCount' => $unreadCount
                ];
                $seenUsers[$otherUser->getId()] = true;
            }
        }

        return $conversations;
    }

    /**
     * Get conversation history between two users
     */
    public function findConversation(User $user1, User $user2): array
    {
        return $this->createQueryBuilder('m')
            ->where('(m.sender = :user1 AND m.recipient = :user2) OR (m.sender = :user2 AND m.recipient = :user1)')
            ->setParameter('user1', $user1)
            ->setParameter('user2', $user2)
            ->orderBy('m.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Count unread messages for a user
     */
    public function countUnread(User $user): int
    {
        return (int) $this->createQueryBuilder('m')
            ->select('COUNT(m.id)')
            ->where('m.recipient = :user AND m.isRead = false')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Mark messages as read between two users
     */
    public function markAsRead(User $recipient, User $sender): void
    {
        $this->createQueryBuilder('m')
            ->update()
            ->set('m.isRead', 'true')
            ->where('m.recipient = :recipient AND m.sender = :sender AND m.isRead = false')
            ->setParameter('recipient', $recipient)
            ->setParameter('sender', $sender)
            ->getQuery()
            ->execute();
    }
}

