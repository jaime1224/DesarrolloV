<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Inscripcion;
use Authorization\IdentityInterface;

/**
 * Inscripcion policy
 */
class InscripcionPolicy
{
    /**
     * Check if $user can add Inscripcion
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Inscripcion $inscripcion
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Inscripcion $inscripcion)
    {
    }

    /**
     * Check if $user can edit Inscripcion
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Inscripcion $inscripcion
     * @return bool
     */
    public function canEdit(IdentityInterface $user, Inscripcion $inscripcion)
    {
    }

    /**
     * Check if $user can delete Inscripcion
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Inscripcion $inscripcion
     * @return bool
     */
    public function canDelete(IdentityInterface $user, Inscripcion $inscripcion)
    {
    }

    /**
     * Check if $user can view Inscripcion
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Inscripcion $inscripcion
     * @return bool
     */
    public function canView(IdentityInterface $user, Inscripcion $inscripcion)
    {
    }
}
