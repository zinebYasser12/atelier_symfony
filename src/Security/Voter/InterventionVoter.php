<?php

namespace App\Security\Voter;

use App\Entity\Intervention;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

final class InterventionVoter extends Voter
{
    public const CLOTURER = 'INTERVENTION_CLOTURER';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return $attribute === self::CLOTURER && $subject instanceof Intervention;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        return $user instanceof UserInterface
            && in_array('ROLE_TECHNICIEN', $user->getRoles(), true)
            && $subject->getStatut() !== 'clos';
    }
}
