<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Facultad> $facultads
 */
?>
<div class="facultads index content">
    <?= $this->Html->link(__('New Facultad'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Facultads') ?></h3>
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
                <?php foreach ($facultads as $facultad): ?>
                <tr>
                    <td><?= $this->Number->format($facultad->id) ?></td>
                    <td><?= h($facultad->nombre) ?></td>
                    <td><?= h($facultad->created) ?></td>
                    <td><?= h($facultad->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $facultad->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $facultad->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $facultad->id], ['confirm' => __('Are you sure you want to delete # {0}?', $facultad->id)]) ?>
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
