<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Horarios Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Expositors
 * @property \App\Model\Table\SalonesTable&\Cake\ORM\Association\BelongsTo $Salons
 *
 * @method \App\Model\Entity\Horario newEmptyEntity()
 * @method \App\Model\Entity\Horario newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Horario> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Horario get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Horario findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Horario patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Horario> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Horario|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Horario saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Horario>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Horario>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Horario>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Horario> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Horario>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Horario>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Horario>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Horario> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class HorariosTable extends Table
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

        $this->setTable('horarios');
        $this->setDisplayField('titulo_evento');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Expositors', [
            'foreignKey' => 'expositor_id',
            'className' => 'Users',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Salons', [
            'foreignKey' => 'salon_id',
            'className' => 'Salones',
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
            ->integer('expositor_id')
            ->notEmptyString('expositor_id');

        $validator
            ->integer('salon_id')
            ->notEmptyString('salon_id');

        $validator
            ->scalar('titulo_evento')
            ->maxLength('titulo_evento', 255)
            ->requirePresence('titulo_evento', 'create')
            ->notEmptyString('titulo_evento');

        $validator
            ->scalar('descripcion')
            ->allowEmptyString('descripcion');

        $validator
            ->date('fecha')
            ->requirePresence('fecha', 'create')
            ->notEmptyDate('fecha');

        $validator
            ->time('hora_inicio')
            ->requirePresence('hora_inicio', 'create')
            ->notEmptyTime('hora_inicio');

        $validator
            ->time('hora_fin')
            ->requirePresence('hora_fin', 'create')
            ->notEmptyTime('hora_fin');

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
        $rules->add($rules->existsIn(['expositor_id'], 'Expositors'), ['errorField' => 'expositor_id']);
        $rules->add($rules->existsIn(['salon_id'], 'Salons'), ['errorField' => 'salon_id']);

        return $rules;
    }
}
