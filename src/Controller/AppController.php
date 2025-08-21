<?php

declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\Datasource\EntityInterface;
use Authorization\Exception\ForbiddenException;

class AppController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
        $this->loadComponent('Authentication.Authentication');
        $this->loadComponent('Authorization.Authorization');

        // $this->loadComponent('FormProtection');
    }

    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);

        $this->Authentication->addUnauthenticatedActions(['unauth']);

        if (in_array($this->request->getParam('action'), ['index', 'view', 'unauth'])) {
            $this->Authorization->skipAuthorization();
        }

        // --- AUTORIZACIÓN AUTOMÁTICA SEGURA ---
        $action = $this->request->getParam('action');
        $controllerName = $this->request->getParam('controller');

        try {
            if (!isset($this->modelClass)) {
                $this->modelClass = $controllerName;
            }

            if (!isset($this->{$this->modelClass})) {
                // Línea corregida: uso moderno de CakePHP para obtener el modelo
                $this->{$this->modelClass} = $this->fetchTable($this->modelClass);
            }

            $entity = null;

            switch ($action) {
                case 'add':
                    $entity = $this->{$this->modelClass}->newEmptyEntity();
                    break;
                case 'edit':
                case 'view':
                case 'delete':
                    $id = $this->request->getParam('pass.0');
                    if ($id !== null) {
                        $entity = $this->{$this->modelClass}->get($id);
                    }
                    break;
            }

            if ($entity instanceof EntityInterface) {
                $this->Authorization->authorize($entity);
            }

        } catch (\Exception $e) {
            // Si ocurre un error y el modelo no existe, simplemente ignora.
            // Alternativamente, puedes lanzar una excepción si quieres depurar más fuerte.
            // throw new ForbiddenException('Error de autorización: ' . $e->getMessage());
        }
    }
}
