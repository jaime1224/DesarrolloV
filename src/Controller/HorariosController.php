<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Horarios Controller
 *
 * @property \App\Model\Table\HorariosTable $Horarios
 * @property \Authorization\Controller\Component\AuthorizationComponent $Authorization
 */
class HorariosController extends AppController
{
    /**
     * Initialize controller
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Authorization.Authorization');
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Horarios->find()
            ->contain(['Expositors', 'Salons']);
        $query = $this->Authorization->applyScope($query);
        $horarios = $this->paginate($query);

        $this->set(compact('horarios'));
    }

    /**
     * View method
     *
     * @param string|null $id Horario id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $horario = $this->Horarios->get($id, contain: ['Expositors', 'Salons']);
        $this->Authorization->authorize($horario);
        $this->set(compact('horario'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $horario = $this->Horarios->newEmptyEntity();
        $this->Authorization->authorize($horario);
        if ($this->request->is('post')) {
            $horario = $this->Horarios->patchEntity($horario, $this->request->getData());
            if ($this->Horarios->save($horario)) {
                $this->Flash->success(__('The horario has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The horario could not be saved. Please, try again.'));
        }
        $expositors = $this->Horarios->Expositors->find('list', limit: 200)->all();
        $salons = $this->Horarios->Salons->find('list', limit: 200)->all();
        $this->set(compact('horario', 'expositors', 'salons'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Horario id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $horario = $this->Horarios->get($id, contain: []);
        $this->Authorization->authorize($horario);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $horario = $this->Horarios->patchEntity($horario, $this->request->getData());
            if ($this->Horarios->save($horario)) {
                $this->Flash->success(__('The horario has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The horario could not be saved. Please, try again.'));
        }
        $expositors = $this->Horarios->Expositors->find('list', limit: 200)->all();
        $salons = $this->Horarios->Salons->find('list', limit: 200)->all();
        $this->set(compact('horario', 'expositors', 'salons'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Horario id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $horario = $this->Horarios->get($id);
        $this->Authorization->authorize($horario);
        if ($this->Horarios->delete($horario)) {
            $this->Flash->success(__('The horario has been deleted.'));
        } else {
            $this->Flash->error(__('The horario could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
