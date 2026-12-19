<?php

namespace App\Service;

use App\Entity\Personne;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

#[AsAlias(Notificateur::class, when: ['dev', 'test'])]
class NotificateurJournal implements Notificateur
{
    public function __construct(private LoggerInterface $logger) {}

    public function prevenir(Personne $personne, string $message): void
    {
        $this->logger->info(sprintf('Message pour %s : %s', $personne->getNom(), $message));
    }
}
