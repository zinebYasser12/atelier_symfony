<?php

namespace App\Factory;

use App\Entity\Intervention;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

final class InterventionFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Intervention::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'description' => self::faker()->randomElement([
                'Ecran fissuré', 'Port USB mort', 'Ne démarre plus', 'Surchauffe',
                'Clavier usé', 'Wi-Fi instable', 'Ventilateur bruyant', 'Charnière cassée',
            ]),
            'statut' => self::faker()->randomElement(['recu', 'en_cours', 'clos']),
            'machine' => MachineFactory::new(),
        ];
    }
}
