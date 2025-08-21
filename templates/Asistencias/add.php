<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Asistencia $asistencia
 * @var \Cake\Collection\CollectionInterface|string[] $users
 * @var \Cake\Collection\CollectionInterface|string[] $capacitaciones
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Asistencias'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="asistencias form content">
            <?= $this->Form->create($asistencia) ?>
            <fieldset>
                <legend><?= __('Add Asistencia') ?></legend>
                <?php
                    echo $this->Form->control('user_id', ['options' => $users]);
                    echo $this->Form->control('capacitacion_id', ['options' => $capacitaciones]);
                    echo $this->Form->control('asistencia');
                    echo $this->Form->control('observaciones');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
