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
            <?= $this->Html->link(__('List Centro Regionales'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="centroRegionales form content">
            <?= $this->Form->create($centroRegionale) ?>
            <fieldset>
                <legend><?= __('Add Centro Regionale') ?></legend>
                <?php
                    echo $this->Form->control('nombre');
                    echo $this->Form->control('direccion');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
