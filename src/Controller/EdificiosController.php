<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Edificios Controller
 *
 * @property \App\Model\Table\EdificiosTable $Edificios
 * @property \Authorization\Controller\Component\AuthorizationComponent $Authorization
 */
class EdificiosController extends AppController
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
        $query = $this->Edificios->find();
        $query = $this->Authorization->applyScope($query);
        $edificios = $this->paginate($query);

        $this->set(compact('edificios'));
    }

    /**
     * View method
     *
     * @param string|null $id Edificio id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $edificio = $this->Edificios->get($id, contain: ['Salones']);
        $this->Authorization->authorize($edificio);
        $this->set(compact('edificio'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $edificio = $this->Edificios->newEmptyEntity();
        $this->Authorization->authorize($edificio);
        if ($this->request->is('post')) {
            $edificio = $this->Edificios->patchEntity($edificio, $this->request->getData());
            if ($this->Edificios->save($edificio)) {
                $this->Flash->success(__('The edificio has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The edificio could not be saved. Please, try again.'));
        }
        $this->set(compact('edificio'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Edificio id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $edificio = $this->Edificios->get($id, contain: []);
        $this->Authorization->authorize($edificio);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $edificio = $this->Edificios->patchEntity($edificio, $this->request->getData());
            if ($this->Edificios->save($edificio)) {
                $this->Flash->success(__('The edificio has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The edificio could not be saved. Please, try again.'));
        }
        $this->set(compact('edificio'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Edificio id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $edificio = $this->Edificios->get($id);
        $this->Authorization->authorize($edificio);
        if ($this->Edificios->delete($edificio)) {
            $this->Flash->success(__('The edificio has been deleted.'));
        } else {
            $this->Flash->error(__('The edificio could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
