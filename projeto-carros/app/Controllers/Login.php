<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Login extends BaseController
{
    public function index()
    {
        $sessao = session();

        if ($sessao->has('admin_id')) {
            return redirect()->to(site_url('admin'));
        }

        if (!$this->request->is('post')) {
            return view('login', ['titulo' => 'Entrar no painel']);
        }

        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        if (!is_string($email) || !is_string($senha)) {
            return view('login', ['titulo' => 'Entrar no painel', 'erro' => 'E-mail ou senha inválidos.']);
        }

        $usuario = model(UsuarioModel::class)->where('email', trim($email))->first();

        if (!$usuario || !password_verify($senha, $usuario->senha_hash)) {
            return view('login', ['titulo' => 'Entrar no painel', 'erro' => 'E-mail ou senha inválidos.']);
        }

        $sessao->regenerate(true);
        $sessao->set(['admin_id' => $usuario->id, 'admin_nome' => $usuario->nome]);
        return redirect()->to(site_url('admin'));
    }

    public function sair()
    {
        session()->destroy();
        return redirect()->to(site_url('/'));
    }
}
