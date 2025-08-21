<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Capacitaciones Model
 *
 * @property \App\Model\Table\UnidadsTable&\Cake\ORM\Association\BelongsTo $Unidads
 * @property \App\Model\Table\CentroRegionalesTable&\Cake\ORM\Association\BelongsTo $CentroRegionals
 * @property \App\Model\Table\FacultadsTable&\Cake\ORM\Association\BelongsTo $Facultads
 *
 * @method \App\Model\Entity\Capacitacione newEmptyEntity()
 * @method \App\Model\Entity\Capacitacione newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Capacitacione> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Capacitacione get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Capacitacione findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Capacitacione patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Capacitacione> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Capacitacione|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Capacitacione saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Capacitacione>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Capacitacione>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Capacitacione>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Capacitacione> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Capacitacione>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Capacitacione>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Capacitacione>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Capacitacione> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class CapacitacionesTable extends Table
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

        $this->setTable('capacitaciones');
        $this->setDisplayField('seminario_taller');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Unidads', [
            'foreignKey' => 'unidad_id',
        ]);
        $this->belongsTo('CentroRegionals', [
            'foreignKey' => 'centro_regional_id',
            'className' => 'CentroRegionales',
        ]);
        $this->belongsTo('Facultads', [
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
            ->date('fecha')
            ->requirePresence('fecha', 'create')
            ->notEmptyDate('fecha');

        $validator
            ->scalar('seminario_taller')
            ->maxLength('seminario_taller', 255)
            ->requirePresence('seminario_taller', 'create')
            ->notEmptyString('seminario_taller');

        $validator
            ->scalar('expositor')
            ->maxLength('expositor', 150)
            ->allowEmptyString('expositor');

        $validator
            ->scalar('enlace')
            ->maxLength('enlace', 255)
            ->allowEmptyString('enlace');

        $validator
            ->scalar('lugar')
            ->maxLength('lugar', 150)
            ->allowEmptyString('lugar');

        $validator
            ->scalar('horarios')
            ->maxLength('horarios', 150)
            ->allowEmptyString('horarios');

        $validator
            ->integer('cantidad_de_horas')
            ->allowEmptyString('cantidad_de_horas');

        $validator
            ->scalar('modalidad')
            ->allowEmptyString('modalidad');

        $validator
            ->integer('unidad_id')
            ->allowEmptyString('unidad_id');

        $validator
            ->integer('centro_regional_id')
            ->allowEmptyString('centro_regional_id');

        $validator
            ->integer('facultad_id')
            ->allowEmptyString('facultad_id');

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
        $rules->add($rules->existsIn(['unidad_id'], 'Unidads'), ['errorField' => 'unidad_id']);
        $rules->add($rules->existsIn(['centro_regional_id'], 'CentroRegionals'), ['errorField' => 'centro_regional_id']);
        $rules->add($rules->existsIn(['facultad_id'], 'Facultads'), ['errorField' => 'facultad_id']);

        return $rules;
    }
}
