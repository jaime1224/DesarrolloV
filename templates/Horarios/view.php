<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Horario $horario
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Horario'), ['action' => 'edit', $horario->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Horario'), ['action' => 'delete', $horario->id], ['confirm' => __('Are you sure you want to delete # {0}?', $horario->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Horarios'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Horario'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="horarios view content">
            <h3><?= h($horario->titulo_evento) ?></h3>
            <table>
                <tr>
                    <th><?= __('Expositor') ?></th>
                    <td><?= $horario->hasValue('expositor') ? $this->Html->link($horario->expositor->email, ['controller' => 'Users', 'action' => 'view', $horario->expositor->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Salon') ?></th>
                    <td><?= $horario->hasValue('salon') ? $this->Html->link($horario->salon->nombre, ['controller' => 'Salones', 'action' => 'view', $horario->salon->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Titulo Evento') ?></th>
                    <td><?= h($horario->titulo_evento) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($horario->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha') ?></th>
                    <td><?= h($horario->fecha) ?></td>
                </tr>
                <tr>
                    <th><?= __('Hora Inicio') ?></th>
                    <td><?= h($horario->hora_inicio) ?></td>
                </tr>
                <tr>
                    <th><?= __('Hora Fin') ?></th>
                    <td><?= h($horario->hora_fin) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($horario->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($horario->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Descripcion') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($horario->descripcion)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>