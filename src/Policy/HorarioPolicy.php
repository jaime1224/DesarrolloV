<?php
declare(strict_types=1);

namespace App\Policy;

use App\Model\Entity\Horario;
use Authorization\IdentityInterface;

/**
 * Horario policy
 */
class HorarioPolicy
{
    /**
     * Check if $user can add Horario
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Horario $horario
     * @return bool
     */
    public function canAdd(IdentityInterface $user, Horario $horario)
    {
    }

    /**
     * Check if $user can edit Horario
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Horario $horario
     * @return bool
     */
    public function canEdit(IdentityInterface $user, Horario $horario)
    {
    }

    /**
     * Check if $user can delete Horario
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Horario $horario
     * @return bool
     */
    public function canDelete(IdentityInterface $user, Horario $horario)
    {
    }

    /**
     * Check if $user can view Horario
     *
     * @param \Authorization\IdentityInterface $user The user.
     * @param \App\Model\Entity\Horario $horario
     * @return bool
     */
    public function canView(IdentityInterface $user, Horario $horario)
    {
    }
}
