<?php

namespace App\Controllers;

use App\Models\AnuncioModel;
use App\Models\MarcaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    public function index()
    {
        $busca = $this->request->getGet('busca');
        $marca = $this->request->getGet('marca');
        $busca = is_string($busca) ? trim($busca) : '';
        $marca = is_string($marca) && ctype_digit($marca) ? (int) $marca : 0;

        $model = model(AnuncioModel::class)->comVeiculo();

        if ($busca !== '') {
            $model->groupStart()
                ->like('modelos.nome', $busca)
                ->orLike('anuncios.versao', $busca)
                ->groupEnd();
        }

        if ($marca > 0) {
            $model->where('marcas.id', $marca);
        }

        $dados['titulo'] = 'Carros anunciados';
        $dados['busca'] = $busca;
        $dados['marca'] = $marca;
        $dados['marcas'] = model(MarcaModel::class)->orderBy('nome')->findAll();
        $dados['anuncios'] = $model->orderBy('anuncios.id', 'DESC')->findAll();
        return view('site/inicio', $dados);
    }

    public function detalhes($id)
    {
        $model = model(AnuncioModel::class);
        $anuncio = $model->comVeiculo()->where('anuncios.id', $id)->first();

        if (!$anuncio) {
            throw PageNotFoundException::forPageNotFound('Anúncio não encontrado.');
        }

        return view('site/detalhes', ['titulo' => $anuncio->marca . ' ' . $anuncio->modelo, 'anuncio' => $anuncio]);
    }
}
