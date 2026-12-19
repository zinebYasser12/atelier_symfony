<?php

namespace App\Factory;

use App\Entity\Personne;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

final class PersonneFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Personne::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'nom' => self::faker()->firstName(),
            'telephone' => self::faker()->numerify('06########'),
        ];
    }
}
