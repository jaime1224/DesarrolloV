<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EdificiosFixture
 */
class EdificiosFixture extends TestFixture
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
                'ubicacion' => 'Lorem ipsum dolor sit amet',
                'created' => '2025-06-04 00:00:34',
                'modified' => '2025-06-04 00:00:34',
            ],
        ];
        parent::init();
    }
}
