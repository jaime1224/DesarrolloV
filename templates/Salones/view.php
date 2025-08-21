<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Salone $salone
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Salone'), ['action' => 'edit', $salone->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Salone'), ['action' => 'delete', $salone->id], ['confirm' => __('Are you sure you want to delete # {0}?', $salone->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Salones'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Salone'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="salones view content">
            <h3><?= h($salone->nombre) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre') ?></th>
                    <td><?= h($salone->nombre) ?></td>
                </tr>
                <tr>
                    <th><?= __('Edificio') ?></th>
                    <td><?= $salone->hasValue('edificio') ? $this->Html->link($salone->edificio->nombre, ['controller' => 'Edificios', 'action' => 'view', $salone->edificio->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Facultad') ?></th>
                    <td><?= $salone->hasValue('facultad') ? $this->Html->link($salone->facultad->nombre, ['controller' => 'Facultads', 'action' => 'view', $salone->facultad->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Tipo') ?></th>
                    <td><?= h($salone->tipo) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($salone->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Capacidad') ?></th>
                    <td><?= $salone->capacidad === null ? '' : $this->Number->format($salone->capacidad) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($salone->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($salone->modified) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>