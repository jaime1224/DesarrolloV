<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Salones Controller
 *
 * @property \App\Model\Table\SalonesTable $Salones
 * @property \Authorization\Controller\Component\AuthorizationComponent $Authorization
 */
class SalonesController extends AppController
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
        $query = $this->Salones->find()
            ->contain(['Edificios', 'Facultads']);
        $query = $this->Authorization->applyScope($query);
        $salones = $this->paginate($query);

        $this->set(compact('salones'));
    }

    /**
     * View method
     *
     * @param string|null $id Salone id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $salone = $this->Salones->get($id, contain: ['Edificios', 'Facultads']);
        $this->Authorization->authorize($salone);
        $this->set(compact('salone'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $salone = $this->Salones->newEmptyEntity();
        $this->Authorization->authorize($salone);
        if ($this->request->is('post')) {
            $salone = $this->Salones->patchEntity($salone, $this->request->getData());
            if ($this->Salones->save($salone)) {
                $this->Flash->success(__('The salone has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The salone could not be saved. Please, try again.'));
        }
        $edificios = $this->Salones->Edificios->find('list', limit: 200)->all();
        $facultads = $this->Salones->Facultads->find('list', limit: 200)->all();
        $this->set(compact('salone', 'edificios', 'facultads'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Salone id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $salone = $this->Salones->get($id, contain: []);
        $this->Authorization->authorize($salone);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $salone = $this->Salones->patchEntity($salone, $this->request->getData());
            if ($this->Salones->save($salone)) {
                $this->Flash->success(__('The salone has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The salone could not be saved. Please, try again.'));
        }
        $edificios = $this->Salones->Edificios->find('list', limit: 200)->all();
        $facultads = $this->Salones->Facultads->find('list', limit: 200)->all();
        $this->set(compact('salone', 'edificios', 'facultads'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Salone id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $salone = $this->Salones->get($id);
        $this->Authorization->authorize($salone);
        if ($this->Salones->delete($salone)) {
            $this->Flash->success(__('The salone has been deleted.'));
        } else {
            $this->Flash->error(__('The salone could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
