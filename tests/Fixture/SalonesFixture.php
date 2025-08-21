<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * SalonesFixture
 */
class SalonesFixture extends TestFixture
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
                'nombre' => 'Lorem ipsum dolor sit amet',
                'edificio_id' => 1,
                'facultad_id' => 1,
                'capacidad' => 1,
                'tipo' => 'Lorem ipsum dolor sit amet',
                'created' => '2025-06-04 00:00:35',
                'modified' => '2025-06-04 00:00:35',
            ],
        ];
        parent::init();
    }
}
