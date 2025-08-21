<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Salone Entity
 *
 * @property int $id
 * @property string $nombre
 * @property int $edificio_id
 * @property int $facultad_id
 * @property int|null $capacidad
 * @property string|null $tipo
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Edificio $edificio
 * @property \App\Model\Entity\Facultad $facultad
 */
class Salone extends Entity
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
        'nombre' => true,
        'edificio_id' => true,
        'facultad_id' => true,
        'capacidad' => true,
        'tipo' => true,
        'created' => true,
        'modified' => true,
        'edificio' => true,
        'facultad' => true,
    ];
}
