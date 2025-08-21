<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Unidads Model
 *
 * @property \App\Model\Table\CapacitacionesTable&\Cake\ORM\Association\HasMany $Capacitaciones
 *
 * @method \App\Model\Entity\Unidad newEmptyEntity()
 * @method \App\Model\Entity\Unidad newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Unidad> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Unidad get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Unidad findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Unidad patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Unidad> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Unidad|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Unidad saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Unidad>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Unidad>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Unidad>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Unidad> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Unidad>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Unidad>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Unidad>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Unidad> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class UnidadsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('unidads');
        $this->setDisplayField('nombre');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Capacitaciones', [
            'foreignKey' => 'unidad_id',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('nombre')
            ->maxLength('nombre', 100)
            ->requirePresence('nombre', 'create')
            ->notEmptyString('nombre');

        $validator
            ->scalar('descripcion')
            ->allowEmptyString('descripcion');

        return $validator;
    }
}
