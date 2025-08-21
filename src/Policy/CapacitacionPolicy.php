<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Capacitacion;
use Authorization\IdentityInterface;

/**
 * Capacitacion policy
 */
class CapacitacionPolicy
{
    /**
     * Check if $user can add Capacitacion
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Capacitacion $capacitacion
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Capacitacion $capacitacion)
    {
    }

    /**
     * Check if $user can edit Capacitacion
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Capacitacion $capacitacion
     * @return bool
     */
    public function canEdit(IdentityInterface $user, Capacitacion $capacitacion)
    {
    }

    /**
     * Check if $user can delete Capacitacion
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Capacitacion $capacitacion
     * @return bool
     */
    public function canDelete(IdentityInterface $user, Capacitacion $capacitacion)
    {
    }

    /**
     * Check if $user can view Capacitacion
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Capacitacion $capacitacion
     * @return bool
     */
    public function canView(IdentityInterface $user, Capacitacion $capacitacion)
    {
    }
}
