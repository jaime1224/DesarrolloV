<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Facultad;
use Authorization\IdentityInterface;

/**
 * Facultad policy
 */
class FacultadPolicy
{
    /**
     * Check if $user can add Facultad
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Facultad $facultad
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Facultad $facultad)
    {
    }

    /**
     * Check if $user can edit Facultad
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Facultad $facultad
     * @return bool
     */
    public function canEdit(IdentityInterface $user, Facultad $facultad)
    {
    }

    /**
     * Check if $user can delete Facultad
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Facultad $facultad
     * @return bool
     */
    public function canDelete(IdentityInterface $user, Facultad $facultad)
    {
    }

    /**
     * Check if $user can view Facultad
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Facultad $facultad
     * @return bool
     */
    public function canView(IdentityInterface $user, Facultad $facultad)
    {
    }
}
