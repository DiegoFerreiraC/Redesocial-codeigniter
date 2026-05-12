<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class AuthController extends BaseController
{
    public function loginForm()
    {
        return view('auth/login');
    }

    public function registerForm()
    {
        return view('auth/register');
    }

    public function register()
    {
        $usuarioModel = new UsuarioModel();

        $nome            = $this->request->getPost('nome');
        $email           = $this->request->getPost('email');
        $senha           = $this->request->getPost('senha');
        $confirmarSenha  = $this->request->getPost('confirmar_senha');

        // Validações
        if (strlen($senha) < 6) {
            return redirect()->back()->with('error', 'A senha deve ter no mínimo 6 caracteres.');
        }

        if ($senha !== $confirmarSenha) {
            return redirect()->back()->with('error', 'As senhas não coincidem.');
        }

        // Verifica se email já existe
        $usuarioExistente = $usuarioModel->where('email', $email)->first();

        if ($usuarioExistente) {
            return redirect()->back()->with('error', 'E-mail já cadastrado.');
        }

        // Hash da senha
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        // Salvar usuário
        $usuarioModel->save([
            'nome'  => $nome,
            'email' => $email,
            'senha' => $senhaHash
        ]);

        return redirect()->to('/login')->with('success', 'Cadastro realizado com sucesso.');
    }

    public function login()
    {
        $session = session();

        $usuarioModel = new UsuarioModel();

        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        $usuario = $usuarioModel->where('email', $email)->first();

        // Verifica usuário e senha
        if ($usuario && password_verify($senha, $usuario['senha'])) {

            // Criar session
            $session->set([
                'id_usuario' => $usuario['id'],
                'nome'       => $usuario['nome'],
                'email'      => $usuario['email'],
                'isLoggedIn' => true
            ]);

            return redirect()
                ->to('/feed')
                ->with('success', 'Bem-vindo, ' . $usuario['nome']);
        }

        return redirect()
            ->back()
            ->with('error', 'Credenciais inválidas.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()
            ->to('/login')
            ->with('success', 'Você saiu da sua conta.');
    }
}