<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuarios';
    protected $returnType = 'object';
    protected $allowedFields = ['nome', 'email', 'senha_hash'];
}
