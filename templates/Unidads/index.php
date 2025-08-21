<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Unidad> $unidads
 */
?>
<div class="unidads index content">
    <?= $this->Html->link(__('New Unidad'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Unidads') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('nombre') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($unidads as $unidad): ?>
                <tr>
                    <td><?= $this->Number->format($unidad->id) ?></td>
                    <td><?= h($unidad->nombre) ?></td>
                    <td><?= h($unidad->created) ?></td>
                    <td><?= h($unidad->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $unidad->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $unidad->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $unidad->id], ['confirm' => __('Are you sure you want to delete # {0}?', $unidad->id)]) ?>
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
