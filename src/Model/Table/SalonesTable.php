<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Salones Model
 *
 * @property \App\Model\Table\EdificiosTable&\Cake\ORM\Association\BelongsTo $Edificios
 * @property \App\Model\Table\FacultadsTable&\Cake\ORM\Association\BelongsTo $Facultads
 *
 * @method \App\Model\Entity\Salone newEmptyEntity()
 * @method \App\Model\Entity\Salone newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Salone> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Salone get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Salone findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Salone patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Salone> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Salone|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Salone saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Salone>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Salone>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Salone>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Salone> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Salone>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Salone>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Salone>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Salone> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SalonesTable extends Table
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

        $this->setTable('salones');
        $this->setDisplayField('nombre');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Edificios', [
            'foreignKey' => 'edificio_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Facultads', [
            'foreignKey' => 'facultad_id',
            'joinType' => 'INNER',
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
            ->integer('edificio_id')
            ->notEmptyString('edificio_id');

        $validator
            ->integer('facultad_id')
            ->notEmptyString('facultad_id');

        $validator
            ->integer('capacidad')
            ->allowEmptyString('capacidad');

        $validator
            ->scalar('tipo')
            ->maxLength('tipo', 50)
            ->allowEmptyString('tipo');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['edificio_id'], 'Edificios'), ['errorField' => 'edificio_id']);
        $rules->add($rules->existsIn(['facultad_id'], 'Facultads'), ['errorField' => 'facultad_id']);

        return $rules;
    }
}
