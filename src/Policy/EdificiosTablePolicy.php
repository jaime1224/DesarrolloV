<?php
declare(strict_types=1);

namespace App\Policy;

use Authorization\IdentityInterface;
use Cake\ORM\Query;

class EdificiosTablePolicy
{
    public function scopeIndex(IdentityInterface $user, Query $query): Query
    {
        // Devuelve todos los edificios por defecto
        return $query;
    }

    public function canAdd(IdentityInterface $user, array $context): bool
    {
        return true;
    }

    public function canView(IdentityInterface $user, array $context): bool
    {
        return true;
    }

    public function canEdit(IdentityInterface $user, array $context): bool
    {
        return true;
    }

    public function canDelete(IdentityInterface $user, array $context): bool
    {
        return true;
    }
}
