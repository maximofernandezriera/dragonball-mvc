<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\DragonBallApi;

class CharactersController extends AppController
{
    private DragonBallApi $api;

    public function initialize(): void
    {
        parent::initialize();
        $this->api = new DragonBallApi();
    }

    public function index(): void
    {
        $page = (int)($this->request->getQuery('page') ?? 1);
        $limit = (int)($this->request->getQuery('limit') ?? 12);

        $result = $this->api->listCharacters($page, $limit);
        $this->set('characters', $result['items']);
        $this->set('pagination', $result['pagination']);
        $this->set('error', $result['error'] ?? null);
        $this->viewBuilder()->setOption('serialize', ['characters', 'pagination', 'error']);
    }

    public function view(int $id)
    {
        $character = $this->api->getCharacter($id);
        if (!$character) {
            $this->Flash->error('Personaje no encontrado.');
            return $this->redirect(['action' => 'index']);
        }
        $this->set('character', $character);
        $this->viewBuilder()->setOption('serialize', ['character']);
    }
}


