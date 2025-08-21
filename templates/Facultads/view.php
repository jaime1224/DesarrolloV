<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Facultad $facultad
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Facultad'), ['action' => 'edit', $facultad->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Facultad'), ['action' => 'delete', $facultad->id], ['confirm' => __('Are you sure you want to delete # {0}?', $facultad->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Facultads'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Facultad'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="facultads view content">
            <h3><?= h($facultad->nombre) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre') ?></th>
                    <td><?= h($facultad->nombre) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($facultad->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($facultad->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($facultad->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Descripcion') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($facultad->descripcion)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Capacitaciones') ?></h4>
                <?php if (!empty($facultad->capacitaciones)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Fecha') ?></th>
                            <th><?= __('Seminario Taller') ?></th>
                            <th><?= __('Expositor') ?></th>
                            <th><?= __('Enlace') ?></th>
                            <th><?= __('Lugar') ?></th>
                            <th><?= __('Horarios') ?></th>
                            <th><?= __('Cantidad De Horas') ?></th>
                            <th><?= __('Modalidad') ?></th>
                            <th><?= __('Unidad Id') ?></th>
                            <th><?= __('Centro Regional Id') ?></th>
                            <th><?= __('Facultad Id') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($facultad->capacitaciones as $capacitacione) : ?>
                        <tr>
                            <td><?= h($capacitacione->id) ?></td>
                            <td><?= h($capacitacione->fecha) ?></td>
                            <td><?= h($capacitacione->seminario_taller) ?></td>
                            <td><?= h($capacitacione->expositor) ?></td>
                            <td><?= h($capacitacione->enlace) ?></td>
                            <td><?= h($capacitacione->lugar) ?></td>
                            <td><?= h($capacitacione->horarios) ?></td>
                            <td><?= h($capacitacione->cantidad_de_horas) ?></td>
                            <td><?= h($capacitacione->modalidad) ?></td>
                            <td><?= h($capacitacione->unidad_id) ?></td>
                            <td><?= h($capacitacione->centro_regional_id) ?></td>
                            <td><?= h($capacitacione->facultad_id) ?></td>
                            <td><?= h($capacitacione->created) ?></td>
                            <td><?= h($capacitacione->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Capacitaciones', 'action' => 'view', $capacitacione->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Capacitaciones', 'action' => 'edit', $capacitacione->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Capacitaciones', 'action' => 'delete', $capacitacione->id], ['confirm' => __('Are you sure you want to delete # {0}?', $capacitacione->id)]) ?>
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
