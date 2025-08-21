<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FacultadsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FacultadsTable Test Case
 */
class FacultadsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\FacultadsTable
     */
    protected $Facultads;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.Facultads',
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
        $config = $this->getTableLocator()->exists('Facultads') ? [] : ['className' => FacultadsTable::class];
        $this->Facultads = $this->getTableLocator()->get('Facultads', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Facultads);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\FacultadsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
