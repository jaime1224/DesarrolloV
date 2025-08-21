<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\CentroRegionale $centroRegionale
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Centro Regionale'), ['action' => 'edit', $centroRegionale->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Centro Regionale'), ['action' => 'delete', $centroRegionale->id], ['confirm' => __('Are you sure you want to delete # {0}?', $centroRegionale->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Centro Regionales'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Centro Regionale'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="centroRegionales view content">
            <h3><?= h($centroRegionale->nombre) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre') ?></th>
                    <td><?= h($centroRegionale->nombre) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($centroRegionale->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($centroRegionale->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($centroRegionale->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Direccion') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($centroRegionale->direccion)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>
