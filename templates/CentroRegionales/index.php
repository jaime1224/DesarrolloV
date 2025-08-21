<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\CentroRegionale> $centroRegionales
 */
?>
<div class="centroRegionales index content">
    <?= $this->Html->link(__('New Centro Regionale'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Centro Regionales') ?></h3>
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
                <?php foreach ($centroRegionales as $centroRegionale): ?>
                <tr>
                    <td><?= $this->Number->format($centroRegionale->id) ?></td>
                    <td><?= h($centroRegionale->nombre) ?></td>
                    <td><?= h($centroRegionale->created) ?></td>
                    <td><?= h($centroRegionale->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $centroRegionale->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $centroRegionale->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $centroRegionale->id], ['confirm' => __('Are you sure you want to delete # {0}?', $centroRegionale->id)]) ?>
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
