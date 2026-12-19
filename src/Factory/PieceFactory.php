<?php

namespace App\Factory;

use App\Entity\Piece;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

final class PieceFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Piece::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'nom' => self::faker()->unique()->randomElement([
                'Alimentation 65 W', 'Barrette RAM 8 Go', 'Carte Wi-Fi',
                'Charnière gauche', 'Haut-parleur', 'Pâte thermique',
            ]),
        ];
    }
}
