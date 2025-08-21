<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Edificio $edificio
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Edificio'), ['action' => 'edit', $edificio->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Edificio'), ['action' => 'delete', $edificio->id], ['confirm' => __('Are you sure you want to delete # {0}?', $edificio->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Edificios'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Edificio'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="edificios view content">
            <h3><?= h($edificio->nombre) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre') ?></th>
                    <td><?= h($edificio->nombre) ?></td>
                </tr>
                <tr>
                    <th><?= __('Ubicacion') ?></th>
                    <td><?= h($edificio->ubicacion) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($edificio->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($edificio->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($edificio->modified) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Salones') ?></h4>
                <?php if (!empty($edificio->salones)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Nombre') ?></th>
                            <th><?= __('Edificio Id') ?></th>
                            <th><?= __('Facultad Id') ?></th>
                            <th><?= __('Capacidad') ?></th>
                            <th><?= __('Tipo') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($edificio->salones as $salone) : ?>
                        <tr>
                            <td><?= h($salone->id) ?></td>
                            <td><?= h($salone->nombre) ?></td>
                            <td><?= h($salone->edificio_id) ?></td>
                            <td><?= h($salone->facultad_id) ?></td>
                            <td><?= h($salone->capacidad) ?></td>
                            <td><?= h($salone->tipo) ?></td>
                            <td><?= h($salone->created) ?></td>
                            <td><?= h($salone->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Salones', 'action' => 'view', $salone->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Salones', 'action' => 'edit', $salone->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Salones', 'action' => 'delete', $salone->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $salone->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>