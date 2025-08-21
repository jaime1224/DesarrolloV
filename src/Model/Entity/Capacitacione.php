<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Capacitacione Entity
 *
 * @property int $id
 * @property \Cake\I18n\Date $fecha
 * @property string $seminario_taller
 * @property string|null $expositor
 * @property string|null $enlace
 * @property string|null $lugar
 * @property string|null $horarios
 * @property int|null $cantidad_de_horas
 * @property string|null $modalidad
 * @property int|null $unidad_id
 * @property int|null $centro_regional_id
 * @property int|null $facultad_id
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Unidad $unidad
 * @property \App\Model\Entity\CentroRegionale $centro_regional
 * @property \App\Model\Entity\Facultad $facultad
 */
class Capacitacione extends Entity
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
        'fecha' => true,
        'seminario_taller' => true,
        'expositor' => true,
        'enlace' => true,
        'lugar' => true,
        'horarios' => true,
        'cantidad_de_horas' => true,
        'modalidad' => true,
        'unidad_id' => true,
        'centro_regional_id' => true,
        'facultad_id' => true,
        'created' => true,
        'modified' => true,
        'unidad' => true,
        'centro_regional' => true,
        'facultad' => true,
    ];
}
