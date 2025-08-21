<?php
declare(strict_types=1);

namespace App\Policy;

use Authorization\IdentityInterface;
use Cake\ORM\Query;

class HorariosTablePolicy
{
    /**
     * Define el scope de acceso al index de la tabla Horarios.
     * Aquí puedes restringir qué registros puede ver cada usuario.
     */
    public function scopeIndex(IdentityInterface $user, Query $query): Query
    {
        // Devuelve todos los registros por defecto
        return $query;

        // Ejemplo de filtrado por usuario:
        // return $query->where(['Horarios.user_id' => $user->getIdentifier()]);
    }
}
