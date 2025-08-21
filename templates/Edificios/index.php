<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Edificio> $edificios
 */
?>
<div class="edificios index content">
    <?= $this->Html->link(__('New Edificio'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Edificios') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('nombre') ?></th>
                    <th><?= $this->Paginator->sort('ubicacion') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($edificios as $edificio): ?>
                <tr>
                    <td><?= $this->Number->format($edificio->id) ?></td>
                    <td><?= h($edificio->nombre) ?></td>
                    <td><?= h($edificio->ubicacion) ?></td>
                    <td><?= h($edificio->created) ?></td>
                    <td><?= h($edificio->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $edificio->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $edificio->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $edificio->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $edificio->id),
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