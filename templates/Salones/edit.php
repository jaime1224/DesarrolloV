<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Salone $salone
 * @var string[]|\Cake\Collection\CollectionInterface $edificios
 * @var string[]|\Cake\Collection\CollectionInterface $facultads
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $salone->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $salone->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Salones'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="salones form content">
            <?= $this->Form->create($salone) ?>
            <fieldset>
                <legend><?= __('Edit Salone') ?></legend>
                <?php
                    echo $this->Form->control('nombre');
                    echo $this->Form->control('edificio_id', ['options' => $edificios]);
                    echo $this->Form->control('facultad_id', ['options' => $facultads]);
                    echo $this->Form->control('capacidad');
                    echo $this->Form->control('tipo');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
