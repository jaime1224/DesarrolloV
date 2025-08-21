<?php

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

use Cake\Utility\Inflector;
use Cake\Utility\Text;

$cakeDescription = 'CakePHP: the rapid development php framework';
?>
<!DOCTYPE html>
<html>

<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>

<?= $this->Html->css('custom')?>
<?= $this->Html->css('carousel') ?>
<?= $this->Html->script('carousel') ?>


</head>

<body>
 





<nav class="navbar navbar-bordered">
  <?= $this->Html->link('LIDS - UTP', '/', ['class' => 'navbar-brand']) ?>
  <div class="navbar-menu">

    <!-- Dropdown: Administración -->
    <div class="dropdown">
      <button class="dropdown-button">Administración</button>
      <div class="dropdown-content">
        <?= $this->Html->link('Unidades', ['controller' => 'Unidads', 'action' => 'index']) ?>
        <?= $this->Html->link('Centro Regionales', ['controller' => 'CentroRegionales', 'action' => 'index']) ?>
        <?= $this->Html->link('Facultades', ['controller' => 'Facultads', 'action' => 'index']) ?>
        <?= $this->Html->link('Roles', ['controller' => 'Roles', 'action' => 'index']) ?>
        <?= $this->Html->link('Usuarios por Rol', ['controller' => 'RolesUsers', 'action' => 'index']) ?>


      </div>
    </div>

    <!-- Dropdown: Gestión Académica -->
    <div class="dropdown">
      <button class="dropdown-button">Gestión Académica</button>
      <div class="dropdown-content">
        <?= $this->Html->link('Asistencias', ['controller' => 'Asistencias', 'action' => 'index']) ?>
        <?= $this->Html->link('Inscripciones', ['controller' => 'Inscripciones', 'action' => 'index']) ?>
      </div>
    </div>

    <!-- Otras secciones -->
      <?= $this->getRequest()->getAttribute('identity') ?
                "Logged in as: " . $this->getRequest()->getAttribute('identity')->getOriginalData()['email'] :''; ?>
    <?= $this->Html->link('Contacto', ['controller' => 'Pages', 'action' => 'display', 'contact'], ['class' => 'navbar-link']) ?> 
  


    <!-- Dropdown: Gestión Académica -->
    <div class="dropdown">
      <button class="dropdown-button">Perfil</button>
      <div class="dropdown-content">
          <?= $this->getRequest()->getAttribute('identity') ?
                "Logged in as: " . $this->getRequest()->getAttribute('identity')
                    ->getOriginalData()['email'] :
                ''; ?>
                    <?= $this->getRequest()->getAttribute('identity') ?
                $this->Html->link(
                    'Logout',
                    ['controller' => 'Users', 'action' => 'logout']
                ) :
                $this->Html->link(
                    'Login',
                    ['controller' => 'Users', 'action' => 'login']
                ); ?>
      </div>
    </div>

</div>

</nav>







    <main class="main">
        <div class="container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </main>
    <footer>
  Todos los derechos reservados &copy; Laboratorio de Investigación y Desarrollo de Software LIDS - UTP Centro Regional de Chiriquí
</footer>

</body>

</html>
