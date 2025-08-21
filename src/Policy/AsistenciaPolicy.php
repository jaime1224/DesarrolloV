<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Asistencia;
use Authorization\IdentityInterface;

/**
 * Asistencia policy
 */
class AsistenciaPolicy
{
    /**
     * Check if $user can add Asistencia
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Asistencia $asistencia
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Asistencia $asistencia)
    {
    }

    /**
     * Check if $user can edit Asistencia
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Asistencia $asistencia
     * @return bool
     */
    public function canEdit(IdentityInterface $user, Asistencia $asistencia)
    {
    }

    /**
     * Check if $user can delete Asistencia
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Asistencia $asistencia
     * @return bool
     */
    public function canDelete(IdentityInterface $user, Asistencia $asistencia)
    {
    }

    /**
     * Check if $user can view Asistencia
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Asistencia $asistencia
     * @return bool
     */
    public function canView(IdentityInterface $user, Asistencia $asistencia)
    {
    }
}
