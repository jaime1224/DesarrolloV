<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Edificios Model
 *
 * @property \App\Model\Table\SalonesTable&\Cake\ORM\Association\HasMany $Salones
 *
 * @method \App\Model\Entity\Edificio newEmptyEntity()
 * @method \App\Model\Entity\Edificio newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Edificio> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Edificio get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Edificio findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Edificio patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Edificio> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Edificio|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Edificio saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Edificio>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Edificio>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Edificio>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Edificio> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Edificio>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Edificio>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Edificio>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Edificio> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class EdificiosTable extends Table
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

        $this->setTable('edificios');
        $this->setDisplayField('nombre');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Salones', [
            'foreignKey' => 'edificio_id',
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
            ->scalar('ubicacion')
            ->maxLength('ubicacion', 255)
            ->allowEmptyString('ubicacion');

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
        // Aquí puedes agregar reglas de integridad referencial
        return $rules;
    }
}
