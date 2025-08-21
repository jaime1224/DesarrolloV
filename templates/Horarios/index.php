<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Horario> $horarios
 */
?>
<div class="horarios index content">
    <?= $this->Html->link(__('New Horario'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Horarios') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('expositor_id') ?></th>
                    <th><?= $this->Paginator->sort('salon_id') ?></th>
                    <th><?= $this->Paginator->sort('titulo_evento') ?></th>
                    <th><?= $this->Paginator->sort('fecha') ?></th>
                    <th><?= $this->Paginator->sort('hora_inicio') ?></th>
                    <th><?= $this->Paginator->sort('hora_fin') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($horarios as $horario): ?>
                <tr>
                    <td><?= $this->Number->format($horario->id) ?></td>
                    <td><?= $horario->hasValue('expositor') ? $this->Html->link($horario->expositor->email, ['controller' => 'Users', 'action' => 'view', $horario->expositor->id]) : '' ?></td>
                    <td><?= $horario->hasValue('salon') ? $this->Html->link($horario->salon->nombre, ['controller' => 'Salones', 'action' => 'view', $horario->salon->id]) : '' ?></td>
                    <td><?= h($horario->titulo_evento) ?></td>
                    <td><?= h($horario->fecha) ?></td>
                    <td><?= h($horario->hora_inicio) ?></td>
                    <td><?= h($horario->hora_fin) ?></td>
                    <td><?= h($horario->created) ?></td>
                    <td><?= h($horario->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $horario->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $horario->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $horario->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $horario->id),
                            ]
                        ) ?>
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