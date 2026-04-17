<?php

namespace App\Controller;

use App\Entity\Message;
use App\Entity\User;
use App\Repository\MessageRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Messenger\MessageBusInterface;
use App\Message\SendPrivateMessageNotification;
use Doctrine\ORM\EntityManagerInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter;

#[Route('/messages', name: 'app_messages_')]
class MessageController extends AbstractController
{
    public function __construct(
        private MessageRepository $messageRepository,
        private UserRepository $userRepository,
        private EntityManagerInterface $em,
        private MessageBusInterface $messageBus,
    ) {
    }

    #[Route('', name: 'conversations')]
    public function conversations(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        /** @var User $user */
        $user = $this->getUser();

        // Get all conversations with last message for this user
        $conversations = $this->messageRepository->findConversationsWithLastMessage($user);

        // Debug: voir s'il y a des messages
        $allMessages = $this->messageRepository->findBy(
            [],
            ['createdAt' => 'DESC'],
            10
        );

        return $this->render('messages/conversations.html.twig', [
            'conversations' => $conversations,
            'debugMessages' => $allMessages,
        ]);
    }

    #[Route('/conversation/{id}', name: 'conversation')]
    public function conversation(User $otherUser, Request $request): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        /** @var User $user */
        $user = $this->getUser();

        // Get conversation history
        $messages = $this->messageRepository->findConversation($user, $otherUser);

        // Mark all messages from otherUser as read
        $this->messageRepository->markAsRead($user, $otherUser);
        $this->em->flush();

        // Handle new message submission
        if ($request->isMethod('POST')) {
            $content = $request->request->get('content');

            if ($content && trim($content)) {
                $message = new Message();
                $message->setSender($user);
                $message->setRecipient($otherUser);
                $message->setContent($content);

                $this->em->persist($message);
                $this->em->flush();

                // Send async notification
                $this->messageBus->dispatch(
                    new SendPrivateMessageNotification($message->getId(), $user->getId(), $otherUser->getId())
                );

                return $this->redirectToRoute('app_messages_conversation', ['id' => $otherUser->getId()]);
            }
        }

        return $this->render('messages/conversation.html.twig', [
            'otherUser' => $otherUser,
            'messages' => $messages,
        ]);
    }

    #[Route('/new/{userId}', name: 'new', requirements: ['userId' => '\d+'])]
    public function new(int $userId, Request $request): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        /** @var User $user */
        $user = $this->getUser();

        // Fetch recipient user
        $recipient = $this->userRepository->find($userId);
        if (!$recipient) {
            throw $this->createNotFoundException('Utilisateur introuvable');
        }

        if ($user->getId() === $recipient->getId()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas vous envoyer un message à vous-même.');
        }

        if ($request->isMethod('POST')) {
            $content = $request->request->get('content');

            if ($content && trim($content)) {
                $message = new Message();
                $message->setSender($user);
                $message->setRecipient($recipient);
                $message->setContent($content);

                $this->em->persist($message);
                $this->em->flush();

                // Send async notification
                $this->messageBus->dispatch(
                    new SendPrivateMessageNotification($message->getId(), $user->getId(), $recipient->getId())
                );

                $this->addFlash('success', 'Message envoyé avec succès !');
                return $this->redirectToRoute('app_messages_conversation', ['id' => $recipient->getId()]);
            }
        }

        return $this->render('messages/new.html.twig', [
            'recipient' => $recipient,
        ]);
    }
}
