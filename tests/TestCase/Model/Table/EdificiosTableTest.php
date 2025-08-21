<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\EdificiosTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\EdificiosTable Test Case
 */
class EdificiosTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\EdificiosTable
     */
    protected $Edificios;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.Edificios',
        'app.Salones',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Edificios') ? [] : ['className' => EdificiosTable::class];
        $this->Edificios = $this->getTableLocator()->get('Edificios', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Edificios);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\EdificiosTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
