<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Facultades Controller
 *
 * @property \Authorization\Controller\Component\AuthorizationComponent $Authorization
 */
class FacultadesController extends AppController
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
        $query = $this->Facultades->find();
        $query = $this->Authorization->applyScope($query);
        $facultades = $this->paginate($query);

        $this->set(compact('facultades'));
    }

    /**
     * View method
     *
     * @param string|null $id Facultade id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $facultade = $this->Facultades->get($id, contain: []);
        $this->Authorization->authorize($facultade);
        $this->set(compact('facultade'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $facultade = $this->Facultades->newEmptyEntity();
        $this->Authorization->authorize($facultade);
        if ($this->request->is('post')) {
            $facultade = $this->Facultades->patchEntity($facultade, $this->request->getData());
            if ($this->Facultades->save($facultade)) {
                $this->Flash->success(__('The facultade has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The facultade could not be saved. Please, try again.'));
        }
        $this->set(compact('facultade'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Facultade id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $facultade = $this->Facultades->get($id, contain: []);
        $this->Authorization->authorize($facultade);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $facultade = $this->Facultades->patchEntity($facultade, $this->request->getData());
            if ($this->Facultades->save($facultade)) {
                $this->Flash->success(__('The facultade has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The facultade could not be saved. Please, try again.'));
        }
        $this->set(compact('facultade'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Facultade id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $facultade = $this->Facultades->get($id);
        $this->Authorization->authorize($facultade);
        if ($this->Facultades->delete($facultade)) {
            $this->Flash->success(__('The facultade has been deleted.'));
        } else {
            $this->Flash->error(__('The facultade could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
