<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CapacitacionesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\CapacitacionesTable Test Case
 */
class CapacitacionesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\CapacitacionesTable
     */
    protected $Capacitaciones;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.Capacitaciones',
        'app.Unidads',
        'app.CentroRegionals',
        'app.Facultads',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Capacitaciones') ? [] : ['className' => CapacitacionesTable::class];
        $this->Capacitaciones = $this->getTableLocator()->get('Capacitaciones', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Capacitaciones);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\CapacitacionesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\CapacitacionesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
