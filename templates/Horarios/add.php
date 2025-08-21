<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Horario $horario
 * @var \Cake\Collection\CollectionInterface|string[] $expositors
 * @var \Cake\Collection\CollectionInterface|string[] $salons
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Horarios'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="horarios form content">
            <?= $this->Form->create($horario) ?>
            <fieldset>
                <legend><?= __('Add Horario') ?></legend>
                <?php
                    echo $this->Form->control('expositor_id', ['options' => $expositors]);
                    echo $this->Form->control('salon_id', ['options' => $salons]);
                    echo $this->Form->control('titulo_evento');
                    echo $this->Form->control('descripcion');
                    echo $this->Form->control('fecha');
                    echo $this->Form->control('hora_inicio');
                    echo $this->Form->control('hora_fin');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
