<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Facultads Model
 *
 * @property \App\Model\Table\CapacitacionesTable&\Cake\ORM\Association\HasMany $Capacitaciones
 *
 * @method \App\Model\Entity\Facultad newEmptyEntity()
 * @method \App\Model\Entity\Facultad newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Facultad> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Facultad get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Facultad findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Facultad patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Facultad> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Facultad|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Facultad saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Facultad>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Facultad>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Facultad>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Facultad> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Facultad>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Facultad>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Facultad>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Facultad> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacultadsTable extends Table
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

        $this->setTable('facultads');
        $this->setDisplayField('nombre');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Capacitaciones', [
            'foreignKey' => 'facultad_id',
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
