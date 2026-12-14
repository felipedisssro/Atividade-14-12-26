<?php

namespace App\Models;

use CodeIgniter\Model;

class ModeloModel extends Model
{
    protected $table = 'modelos';
    protected $returnType = 'object';

    public function comMarcas()
    {
        return $this->select('modelos.id, modelos.nome, marcas.nome AS marca')
            ->join('marcas', 'marcas.id = modelos.marca_id')
            ->orderBy('marcas.nome')
            ->orderBy('modelos.nome')
            ->findAll();
    }
}
