<?php

namespace App\Models;

use CodeIgniter\Model;

class AnuncioModel extends Model
{
    protected $table = 'anuncios';
    protected $returnType = 'object';
    protected $allowedFields = ['modelo_id', 'versao', 'ano', 'preco', 'quilometragem', 'cidade', 'descricao'];

    public function comVeiculo()
    {
        return $this->select('anuncios.*, marcas.nome AS marca, modelos.nome AS modelo')
            ->join('modelos', 'modelos.id = anuncios.modelo_id')
            ->join('marcas', 'marcas.id = modelos.marca_id');
    }
}
