<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Unidads Controller
 *
 * @property \App\Model\Table\UnidadsTable $Unidads
 */
class UnidadsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Unidads->find();
        $unidads = $this->paginate($query);

        $this->set(compact('unidads'));
    }

    /**
     * View method
     *
     * @param string|null $id Unidad id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $unidad = $this->Unidads->get($id, contain: ['Capacitaciones']);
        $this->set(compact('unidad'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $unidad = $this->Unidads->newEmptyEntity();
        if ($this->request->is('post')) {
            $unidad = $this->Unidads->patchEntity($unidad, $this->request->getData());
            if ($this->Unidads->save($unidad)) {
                $this->Flash->success(__('The unidad has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The unidad could not be saved. Please, try again.'));
        }
        $this->set(compact('unidad'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Unidad id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $unidad = $this->Unidads->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $unidad = $this->Unidads->patchEntity($unidad, $this->request->getData());
            if ($this->Unidads->save($unidad)) {
                $this->Flash->success(__('The unidad has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The unidad could not be saved. Please, try again.'));
        }
        $this->set(compact('unidad'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Unidad id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $unidad = $this->Unidads->get($id);
        if ($this->Unidads->delete($unidad)) {
            $this->Flash->success(__('The unidad has been deleted.'));
        } else {
            $this->Flash->error(__('The unidad could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
