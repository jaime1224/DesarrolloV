<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Horario Entity
 *
 * @property int $id
 * @property int $expositor_id
 * @property int $salon_id
 * @property string $titulo_evento
 * @property string|null $descripcion
 * @property \Cake\I18n\Date $fecha
 * @property \Cake\I18n\Time $hora_inicio
 * @property \Cake\I18n\Time $hora_fin
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\User $expositor
 * @property \App\Model\Entity\Salone $salon
 */
class Horario extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'expositor_id' => true,
        'salon_id' => true,
        'titulo_evento' => true,
        'descripcion' => true,
        'fecha' => true,
        'hora_inicio' => true,
        'hora_fin' => true,
        'created' => true,
        'modified' => true,
        'expositor' => true,
        'salon' => true,
    ];
}
