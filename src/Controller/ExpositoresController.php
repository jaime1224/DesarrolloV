<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Expositores Controller
 *
 * @property \Authorization\Controller\Component\AuthorizationComponent $Authorization
 */
class ExpositoresController extends AppController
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
        $query = $this->Expositores->find();
        $query = $this->Authorization->applyScope($query);
        $expositores = $this->paginate($query);

        $this->set(compact('expositores'));
    }

    /**
     * View method
     *
     * @param string|null $id Expositore id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $expositore = $this->Expositores->get($id, contain: []);
        $this->Authorization->authorize($expositore);
        $this->set(compact('expositore'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $expositore = $this->Expositores->newEmptyEntity();
        $this->Authorization->authorize($expositore);
        if ($this->request->is('post')) {
            $expositore = $this->Expositores->patchEntity($expositore, $this->request->getData());
            if ($this->Expositores->save($expositore)) {
                $this->Flash->success(__('The expositore has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The expositore could not be saved. Please, try again.'));
        }
        $this->set(compact('expositore'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Expositore id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $expositore = $this->Expositores->get($id, contain: []);
        $this->Authorization->authorize($expositore);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $expositore = $this->Expositores->patchEntity($expositore, $this->request->getData());
            if ($this->Expositores->save($expositore)) {
                $this->Flash->success(__('The expositore has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The expositore could not be saved. Please, try again.'));
        }
        $this->set(compact('expositore'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Expositore id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $expositore = $this->Expositores->get($id);
        $this->Authorization->authorize($expositore);
        if ($this->Expositores->delete($expositore)) {
            $this->Flash->success(__('The expositore has been deleted.'));
        } else {
            $this->Flash->error(__('The expositore could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
