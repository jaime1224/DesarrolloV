<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Facultads Controller
 *
 * @property \App\Model\Table\FacultadsTable $Facultads
 */
class FacultadsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Facultads->find();
        $facultads = $this->paginate($query);

        $this->set(compact('facultads'));
    }

    /**
     * View method
     *
     * @param string|null $id Facultad id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $facultad = $this->Facultads->get($id, contain: ['Capacitaciones']);
        $this->set(compact('facultad'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $facultad = $this->Facultads->newEmptyEntity();
        if ($this->request->is('post')) {
            $facultad = $this->Facultads->patchEntity($facultad, $this->request->getData());
            if ($this->Facultads->save($facultad)) {
                $this->Flash->success(__('The facultad has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The facultad could not be saved. Please, try again.'));
        }
        $this->set(compact('facultad'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Facultad id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $facultad = $this->Facultads->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $facultad = $this->Facultads->patchEntity($facultad, $this->request->getData());
            if ($this->Facultads->save($facultad)) {
                $this->Flash->success(__('The facultad has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The facultad could not be saved. Please, try again.'));
        }
        $this->set(compact('facultad'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Facultad id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $facultad = $this->Facultads->get($id);
        if ($this->Facultads->delete($facultad)) {
            $this->Flash->success(__('The facultad has been deleted.'));
        } else {
            $this->Flash->error(__('The facultad could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
