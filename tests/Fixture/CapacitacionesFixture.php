<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CapacitacionesFixture
 */
class CapacitacionesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'fecha' => '2025-06-03',
                'seminario_taller' => 'Lorem ipsum dolor sit amet',
                'expositor' => 'Lorem ipsum dolor sit amet',
                'enlace' => 'Lorem ipsum dolor sit amet',
                'lugar' => 'Lorem ipsum dolor sit amet',
                'horarios' => 'Lorem ipsum dolor sit amet',
                'cantidad_de_horas' => 1,
                'modalidad' => 'Lorem ipsum dolor sit amet',
                'unidad_id' => 1,
                'centro_regional_id' => 1,
                'facultad_id' => 1,
                'created' => '2025-06-03 23:47:46',
                'modified' => '2025-06-03 23:47:46',
            ],
        ];
        parent::init();
    }
}
