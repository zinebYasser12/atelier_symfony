<?php

namespace App\Service;

use App\Entity\Personne;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[AsAlias(Notificateur::class, when: 'prod')]
class NotificateurSms implements Notificateur
{
    public function __construct(private HttpClientInterface $client) {}

    public function prevenir(Personne $personne, string $message): void
    {
        // Adresse fictive : à remplacer par celle d'un vrai fournisseur de SMS
        $this->client->request('POST', 'https://sms.example.com/messages', [
            'json' => ['to' => $personne->getTelephone(), 'text' => $message],
        ])->getStatusCode();
    }
}
