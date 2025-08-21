<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Inscripcione> $inscripciones
 */
?>
<div class="inscripciones index content">
    <?= $this->Html->link(__('New Inscripcione'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Inscripciones') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('user_id') ?></th>
                    <th><?= $this->Paginator->sort('capacitacion_id') ?></th>
                    <th><?= $this->Paginator->sort('fecha_inscripcion') ?></th>
                    <th><?= $this->Paginator->sort('estado') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inscripciones as $inscripcione): ?>
                <tr>
                    <td><?= $this->Number->format($inscripcione->id) ?></td>
                    <td><?= $inscripcione->hasValue('user') ? $this->Html->link($inscripcione->user->email, ['controller' => 'Users', 'action' => 'view', $inscripcione->user->id]) : '' ?></td>
                    <td><?= $inscripcione->hasValue('capacitacione') ? $this->Html->link($inscripcione->capacitacione->seminario_taller, ['controller' => 'Capacitaciones', 'action' => 'view', $inscripcione->capacitacione->id]) : '' ?></td>
                    <td><?= h($inscripcione->fecha_inscripcion) ?></td>
                    <td><?= h($inscripcione->estado) ?></td>
                    <td><?= h($inscripcione->created) ?></td>
                    <td><?= h($inscripcione->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $inscripcione->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $inscripcione->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $inscripcione->id], ['confirm' => __('Are you sure you want to delete # {0}?', $inscripcione->id)]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
