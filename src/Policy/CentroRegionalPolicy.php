<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\CentroRegional;
use Authorization\IdentityInterface;

/**
 * CentroRegional policy
 */
class CentroRegionalPolicy
{
    /**
     * Check if $user can add CentroRegional
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\CentroRegional $centroRegional
     * @return bool
     */
    public function canAdd(IdentityInterface $user, CentroRegional $centroRegional)
    {
    }

    /**
     * Check if $user can edit CentroRegional
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\CentroRegional $centroRegional
     * @return bool
     */
    public function canEdit(IdentityInterface $user, CentroRegional $centroRegional)
    {
    }

    /**
     * Check if $user can delete CentroRegional
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\CentroRegional $centroRegional
     * @return bool
     */
    public function canDelete(IdentityInterface $user, CentroRegional $centroRegional)
    {
    }

    /**
     * Check if $user can view CentroRegional
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\CentroRegional $centroRegional
     * @return bool
     */
    public function canView(IdentityInterface $user, CentroRegional $centroRegional)
    {
    }
}
