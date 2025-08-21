<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Salone> $salones
 */
?>
<div class="salones index content">
    <?= $this->Html->link(__('New Salone'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Salones') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('nombre') ?></th>
                    <th><?= $this->Paginator->sort('edificio_id') ?></th>
                    <th><?= $this->Paginator->sort('facultad_id') ?></th>
                    <th><?= $this->Paginator->sort('capacidad') ?></th>
                    <th><?= $this->Paginator->sort('tipo') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($salones as $salone): ?>
                <tr>
                    <td><?= $this->Number->format($salone->id) ?></td>
                    <td><?= h($salone->nombre) ?></td>
                    <td><?= $salone->hasValue('edificio') ? $this->Html->link($salone->edificio->nombre, ['controller' => 'Edificios', 'action' => 'view', $salone->edificio->id]) : '' ?></td>
                    <td><?= $salone->hasValue('facultad') ? $this->Html->link($salone->facultad->nombre, ['controller' => 'Facultads', 'action' => 'view', $salone->facultad->id]) : '' ?></td>
                    <td><?= $salone->capacidad === null ? '' : $this->Number->format($salone->capacidad) ?></td>
                    <td><?= h($salone->tipo) ?></td>
                    <td><?= h($salone->created) ?></td>
                    <td><?= h($salone->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $salone->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $salone->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $salone->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $salone->id),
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