<?php

namespace App\Service;

use App\Entity\Personne;

interface Notificateur
{
    public function prevenir(Personne $personne, string $message): void;
}
