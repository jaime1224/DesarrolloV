<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Facultade;
use Authorization\IdentityInterface;

/**
 * Facultade policy
 */
class FacultadePolicy
{
    /**
     * Check if $user can add Facultade
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Facultade $facultade
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Facultade $facultade)
    {
    }

    /**
     * Check if $user can edit Facultade
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Facultade $facultade
     * @return bool
     */
    public function canEdit(IdentityInterface $user, Facultade $facultade)
    {
    }

    /**
     * Check if $user can delete Facultade
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Facultade $facultade
     * @return bool
     */
    public function canDelete(IdentityInterface $user, Facultade $facultade)
    {
    }

    /**
     * Check if $user can view Facultade
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Facultade $facultade
     * @return bool
     */
    public function canView(IdentityInterface $user, Facultade $facultade)
    {
    }
}
