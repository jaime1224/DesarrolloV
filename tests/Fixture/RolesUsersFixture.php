<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * RolesUsersFixture
 */
class RolesUsersFixture extends TestFixture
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
                'user_id' => 1,
                'role_id' => 1,
                'created' => '2025-04-20 21:14:36',
                'modified' => '2025-04-20 21:14:36',
            ],
        ];
        parent::init();
    }
}
