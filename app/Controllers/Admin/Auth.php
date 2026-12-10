<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('admin_id')) {
            return redirect()->to(site_url('admin'));
        }
        return view('admin/login');
    }

    public function autenticar()
    {
        $email = trim((string) $this->request->getPost('email'));
        $senha = (string) $this->request->getPost('senha');

        $usuarioModel = new UsuarioModel();
        $usuario = $usuarioModel->encontrarPorEmail($email);

        if (! $usuario || ! password_verify($senha, $usuario['senha'])) {
            session()->setFlashdata('erro', 'E-mail ou senha inválidos.');
            return redirect()->to(site_url('admin/login'))->withInput();
        }

        session()->set([
            'admin_id'    => $usuario['id'],
            'admin_nome'  => $usuario['nome'],
            'admin_email' => $usuario['email'],
            'isLoggedIn'  => true,
        ]);

        return redirect()->to(site_url('admin'));
    }

    public function sair()
    {
        session()->destroy();
        return redirect()->to(site_url('admin/login'));
    }
}
