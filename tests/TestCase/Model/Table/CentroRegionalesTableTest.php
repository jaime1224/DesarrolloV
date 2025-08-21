<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CentroRegionalesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\CentroRegionalesTable Test Case
 */
class CentroRegionalesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\CentroRegionalesTable
     */
    protected $CentroRegionales;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.CentroRegionales',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('CentroRegionales') ? [] : ['className' => CentroRegionalesTable::class];
        $this->CentroRegionales = $this->getTableLocator()->get('CentroRegionales', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->CentroRegionales);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\CentroRegionalesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
