<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Unidad $unidad
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $unidad->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $unidad->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Unidads'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="unidads form content">
            <?= $this->Form->create($unidad) ?>
            <fieldset>
                <legend><?= __('Edit Unidad') ?></legend>
                <?php
                    echo $this->Form->control('nombre');
                    echo $this->Form->control('descripcion');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
