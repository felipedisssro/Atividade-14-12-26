<?php

namespace App\Controllers;

use App\Models\AnuncioModel;
use App\Models\ModeloModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Anuncios extends BaseController
{
    public function index()
    {
        $model = model(AnuncioModel::class);
        $dados['titulo'] = 'Painel de anúncios';
        $dados['anuncios'] = $model->comVeiculo()->orderBy('anuncios.id', 'DESC')->findAll();
        return view('admin/lista', $dados);
    }

    public function inserir()
    {
        return $this->formulario();
    }

    public function editar($id)
    {
        $anuncio = model(AnuncioModel::class)->find($id);

        if (!$anuncio) {
            throw PageNotFoundException::forPageNotFound('Anúncio não encontrado.');
        }

        return $this->formulario($anuncio);
    }

    public function excluir($id)
    {
        $model = model(AnuncioModel::class);

        if (!$model->find($id)) {
            throw PageNotFoundException::forPageNotFound('Anúncio não encontrado.');
        }

        if (!$model->delete($id)) {
            return redirect()->to(site_url('admin'))->with('mensagem', 'Não foi possível excluir o anúncio.');
        }

        return redirect()->to(site_url('admin'))->with('mensagem', 'Anúncio excluído.');
    }

    private function formulario($anuncio = null)
    {
        $modelos = model(ModeloModel::class);
        $dados['titulo'] = 'Novo anúncio';
        $dados['acao'] = 'admin/anuncios/novo';
        $dados['modelos'] = $modelos->comMarcas();
        $dados['campos'] = (array) $anuncio;

        if ($anuncio) {
            $dados['titulo'] = 'Editar anúncio';
            $dados['acao'] = 'admin/anuncios/editar/' . $anuncio->id;
        }

        if (!$this->request->is('post')) {
            return view('admin/formulario', $dados);
        }

        $campos = $this->request->getPost([
            'modelo_id', 'versao', 'ano', 'preco', 'quilometragem', 'cidade', 'descricao',
        ]);
        foreach ($campos as $nome => $valor) {
            $campos[$nome] = is_string($valor) ? trim($valor) : '';
        }
        $campos['preco'] = str_replace(',', '.', $campos['preco'] ?? '');
        $dados['campos'] = $campos;

        $regras = [
            'modelo_id' => 'required|is_natural_no_zero',
            'versao' => 'required|max_length[60]',
            'ano' => 'required|integer|greater_than_equal_to[1900]|less_than_equal_to[' . (date('Y') + 1) . ']',
            'preco' => 'required|greater_than[0]|less_than[100000000]|regex_match[/^[0-9]{1,8}(\.[0-9]{1,2})?$/]',
            'quilometragem' => 'required|is_natural|less_than_equal_to[9999999]',
            'cidade' => 'required|max_length[80]',
            'descricao' => 'required|max_length[3000]',
        ];

        if (!$this->validateData($campos, $regras) || !$modelos->find($campos['modelo_id'])) {
            $dados['erro'] = 'Confira o modelo e os dados do veículo.';
            return view('admin/formulario', $dados);
        }

        $model = model(AnuncioModel::class);
        if ($anuncio) {
            $salvou = $model->update($anuncio->id, $campos);
        } else {
            $salvou = $model->insert($campos);
        }

        if (!$salvou) {
            $dados['erro'] = 'Não foi possível salvar o anúncio.';
            return view('admin/formulario', $dados);
        }

        return redirect()->to(site_url('admin'))->with('mensagem', 'Anúncio salvo.');
    }
}
