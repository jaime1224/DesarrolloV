<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Inscripcione $inscripcione
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Inscripcione'), ['action' => 'edit', $inscripcione->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Inscripcione'), ['action' => 'delete', $inscripcione->id], ['confirm' => __('Are you sure you want to delete # {0}?', $inscripcione->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Inscripciones'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Inscripcione'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="inscripciones view content">
            <h3><?= h($inscripcione->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $inscripcione->hasValue('user') ? $this->Html->link($inscripcione->user->email, ['controller' => 'Users', 'action' => 'view', $inscripcione->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Capacitacione') ?></th>
                    <td><?= $inscripcione->hasValue('capacitacione') ? $this->Html->link($inscripcione->capacitacione->seminario_taller, ['controller' => 'Capacitaciones', 'action' => 'view', $inscripcione->capacitacione->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Estado') ?></th>
                    <td><?= h($inscripcione->estado) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($inscripcione->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Inscripcion') ?></th>
                    <td><?= h($inscripcione->fecha_inscripcion) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($inscripcione->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($inscripcione->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Observaciones') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($inscripcione->observaciones)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>
