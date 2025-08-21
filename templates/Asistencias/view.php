<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Asistencia $asistencia
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Asistencia'), ['action' => 'edit', $asistencia->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Asistencia'), ['action' => 'delete', $asistencia->id], ['confirm' => __('Are you sure you want to delete # {0}?', $asistencia->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Asistencias'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Asistencia'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="asistencias view content">
            <h3><?= h($asistencia->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $asistencia->hasValue('user') ? $this->Html->link($asistencia->user->email, ['controller' => 'Users', 'action' => 'view', $asistencia->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Capacitacione') ?></th>
                    <td><?= $asistencia->hasValue('capacitacione') ? $this->Html->link($asistencia->capacitacione->seminario_taller, ['controller' => 'Capacitaciones', 'action' => 'view', $asistencia->capacitacione->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($asistencia->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($asistencia->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($asistencia->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Asistencia') ?></th>
                    <td><?= $asistencia->asistencia ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Observaciones') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($asistencia->observaciones)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>
