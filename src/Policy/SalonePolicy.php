<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Salone;
use Authorization\IdentityInterface;

/**
 * Salone policy
 */
class SalonePolicy
{
    /**
     * Check if $user can add Salone
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Salone $salone
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Salone $salone)
    {
    }

    /**
     * Check if $user can edit Salone
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Salone $salone
     * @return bool
     */
    public function canEdit(IdentityInterface $user, Salone $salone)
    {
    }

    /**
     * Check if $user can delete Salone
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Salone $salone
     * @return bool
     */
    public function canDelete(IdentityInterface $user, Salone $salone)
    {
    }

    /**
     * Check if $user can view Salone
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Salone $salone
     * @return bool
     */
    public function canView(IdentityInterface $user, Salone $salone)
    {
    }
}
