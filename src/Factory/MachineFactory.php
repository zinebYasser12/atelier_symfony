<?php

namespace App\Factory;

use App\Entity\Machine;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

final class MachineFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Machine::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'serie' => self::faker()->unique()->numerify('F###'),
            'marque' => self::faker()->randomElement(['Lenovo', 'HP', 'Dell']),
            'personne' => PersonneFactory::new(),
        ];
    }
}
