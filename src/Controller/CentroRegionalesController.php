<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * CentroRegionales Controller
 *
 * @property \App\Model\Table\CentroRegionalesTable $CentroRegionales
 */
class CentroRegionalesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->CentroRegionales->find();
        $centroRegionales = $this->paginate($query);

        $this->set(compact('centroRegionales'));
    }

    /**
     * View method
     *
     * @param string|null $id Centro Regionale id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $centroRegionale = $this->CentroRegionales->get($id, contain: []);
        $this->set(compact('centroRegionale'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $centroRegionale = $this->CentroRegionales->newEmptyEntity();
        if ($this->request->is('post')) {
            $centroRegionale = $this->CentroRegionales->patchEntity($centroRegionale, $this->request->getData());
            if ($this->CentroRegionales->save($centroRegionale)) {
                $this->Flash->success(__('The centro regionale has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The centro regionale could not be saved. Please, try again.'));
        }
        $this->set(compact('centroRegionale'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Centro Regionale id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $centroRegionale = $this->CentroRegionales->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $centroRegionale = $this->CentroRegionales->patchEntity($centroRegionale, $this->request->getData());
            if ($this->CentroRegionales->save($centroRegionale)) {
                $this->Flash->success(__('The centro regionale has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The centro regionale could not be saved. Please, try again.'));
        }
        $this->set(compact('centroRegionale'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Centro Regionale id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $centroRegionale = $this->CentroRegionales->get($id);
        if ($this->CentroRegionales->delete($centroRegionale)) {
            $this->Flash->success(__('The centro regionale has been deleted.'));
        } else {
            $this->Flash->error(__('The centro regionale could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
