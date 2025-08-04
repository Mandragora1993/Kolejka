<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return $this->response->setJSON([
            'message' => 'System Kolejek Górskich API',
            'version' => '1.0.0',
            'endpoints' => [
                'GET /api/coasters' => 'Pobierz wszystkie kolejki',
                'POST /api/coasters' => 'Utwórz nową kolejkę',
                'GET /api/coasters/:id' => 'Pobierz konkretną kolejkę',
                'PUT /api/coasters/:id' => 'Zaktualizuj kolejkę',
                'POST /api/coasters/:id/wagons' => 'Dodaj wagon',
                'GET /api/coasters/:id/wagons' => 'Pobierz wagony kolejki',
                'DELETE /api/coasters/:id/wagons/:wagonId' => 'Usuń wagon'
            ]
        ]);
    }
}
