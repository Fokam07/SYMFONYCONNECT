<?php

namespace App\MessageHandler;

use App\Message\SendPrivateMessageNotification;
use App\Repository\MessageRepository;
use App\Repository\UserRepository;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;

#[AsMessageHandler]
class SendPrivateMessageNotificationHandler
{
    public function __construct(
        private MessageRepository $messageRepository,
        private UserRepository $userRepository,
        private MailerInterface $mailer,
    ) {
    }

    public function __invoke(SendPrivateMessageNotification $message): void
    {
        $privateMessage = $this->messageRepository->find($message->getMessageId());
        if (!$privateMessage) {
            return;
        }

        $sender = $this->userRepository->find($message->getSenderId());
        $recipient = $this->userRepository->find($message->getRecipientId());

        if (!$sender || !$recipient) {
            return;
        }

        $email = (new TemplatedEmail())
            ->from('noreply@symfonyconnect.local')
            ->to($recipient->getEmail())
            ->subject("Nouveau message privé de {$sender->getUsername()}")
            ->htmlTemplate('emails/private_message.html.twig')
            ->context([
                'sender' => $sender,
                'recipient' => $recipient,
                'message' => $privateMessage,
            ]);

        $this->mailer->send($email);
    }
}
