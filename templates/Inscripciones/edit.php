<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Inscripcione $inscripcione
 * @var string[]|\Cake\Collection\CollectionInterface $users
 * @var string[]|\Cake\Collection\CollectionInterface $capacitaciones
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $inscripcione->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $inscripcione->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Inscripciones'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="inscripciones form content">
            <?= $this->Form->create($inscripcione) ?>
            <fieldset>
                <legend><?= __('Edit Inscripcione') ?></legend>
                <?php
                    echo $this->Form->control('user_id', ['options' => $users]);
                    echo $this->Form->control('capacitacion_id', ['options' => $capacitaciones]);
                    echo $this->Form->control('fecha_inscripcion', ['empty' => true]);
                    echo $this->Form->control('estado');
                    echo $this->Form->control('observaciones');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
