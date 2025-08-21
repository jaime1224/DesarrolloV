<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\UnidadsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\UnidadsTable Test Case
 */
class UnidadsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\UnidadsTable
     */
    protected $Unidads;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.Unidads',
        'app.Capacitaciones',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Unidads') ? [] : ['className' => UnidadsTable::class];
        $this->Unidads = $this->getTableLocator()->get('Unidads', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Unidads);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\UnidadsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
