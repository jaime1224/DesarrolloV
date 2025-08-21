<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Expositore;
use Authorization\IdentityInterface;

/**
 * Expositore policy
 */
class ExpositorePolicy
{
    /**
     * Check if $user can add Expositore
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Expositore $expositore
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Expositore $expositore)
    {
    }

    /**
     * Check if $user can edit Expositore
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Expositore $expositore
     * @return bool
     */
    public function canEdit(IdentityInterface $user, Expositore $expositore)
    {
    }

    /**
     * Check if $user can delete Expositore
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Expositore $expositore
     * @return bool
     */
    public function canDelete(IdentityInterface $user, Expositore $expositore)
    {
    }

    /**
     * Check if $user can view Expositore
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Expositore $expositore
     * @return bool
     */
    public function canView(IdentityInterface $user, Expositore $expositore)
    {
    }
}
