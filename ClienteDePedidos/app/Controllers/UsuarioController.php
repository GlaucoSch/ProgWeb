<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController extends BaseController
{
    protected UsuarioModel $model;

    public function __construct()
    {
        $this->model = new UsuarioModel();
    }

    protected function usuarioLogado(): ?array
    {
        return session()->get('usuario');
    }

    protected function usuarioAtualId(): ?int
    {
        $usuario = $this->usuarioLogado();

        return $usuario['id'] ?? null;
    }

    protected function isSuperAdmin(): bool
    {
        $usuario = $this->usuarioLogado();

        return !empty($usuario['tipo']) && $usuario['tipo'] === 'super_admin';
    }

    protected function verificarPermissaoSuperAdmin()
    {
        if (! $this->isSuperAdmin()) {
            return redirect()->to('/produtos')->with('erros', 'Sem permissão.');
        }

        return null;
    }

    protected function validarEmailUnico(string $email, ?int $id = null): bool
    {
        $builder = $this->model->where('email', $email);

        if ($id) {
            $builder->where('id !=', $id);
        }

        return $builder->first() === null;
    }

    public function cadastrar()
    {
        return view('pages/auth/cadastrar');
    }

    public function salvarUsuario()
    {
        $senha = $this->request->getPost('senha');

        if (empty($senha)) {
            return redirect()->back()->withInput()->with('erros', 'Informe uma senha.');
        }

        $email = $this->request->getPost('email');

        if (! $this->validarEmailUnico($email)) {
            return redirect()->back()->withInput()->with('erros', 'Este e-mail já está cadastrado.');
        }

        $primeiroUsuario = $this->model->countAll() === 0;

        $data = [
            'nome' => $this->request->getPost('nome'),
            'email' => $email,
            'senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
            'tipo' => $primeiroUsuario ? 'super_admin' : 'usuario',
            'ativo' => 1,
        ];

        if (! $this->model->insert($data)) {
            return redirect()->back()->withInput()->with('erros', 'Erro ao salvar.');
        }

        return redirect()->to('/login')->with('sucesso', 'Conta criada. Faça o login.');
    }

    public function login()
    {
        return view('pages/auth/login');
    }

    public function autenticar()
    {
        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');
        $registro = $this->model->where('email', $email)->first();

        if ($registro && password_verify($senha, $registro['senha_hash'])) {
            if (!empty($registro['ativo']) && (int) $registro['ativo'] === 0) {
                return redirect()->to('/login')->with('erros', 'Sua conta está bloqueada.')->withInput();
            }

            session()->set('logado', true);
            session()->set('usuario', $registro);

            return redirect()->to('/cardapio');
        }

        return redirect()->to('/login')->with('erros', 'Credenciais inválidas')->withInput();
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/')->with('sucesso', 'Você saiu do sistema.');
    }

    public function index()
    {
        $permissao = $this->verificarPermissaoSuperAdmin();
        if ($permissao) {
            return $permissao;
        }

        $usuarios = $this->model
            ->orderBy('tipo', 'ASC')
            ->orderBy('email', 'ASC')
            ->findAll();

        return view('pages/usuarios/index', ['usuarios' => $usuarios]);
    }

    public function novo()
    {
        $permissao = $this->verificarPermissaoSuperAdmin();
        if ($permissao) {
            return $permissao;
        }

        return view('pages/usuarios/form', ['usuario' => null]);
    }

    public function salvar()
    {
        $permissao = $this->verificarPermissaoSuperAdmin();
        if ($permissao) {
            return $permissao;
        }

        $senha = $this->request->getPost('senha');
        if (empty($senha)) {
            return redirect()->back()->withInput()->with('erros', 'Informe uma senha.');
        }

        $email = $this->request->getPost('email');
        if (! $this->validarEmailUnico($email)) {
            return redirect()->back()->withInput()->with('erros', 'Este e-mail já está cadastrado.');
        }

        $dados = [
            'nome' => $this->request->getPost('nome'),
            'email' => $email,
            'senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
            'tipo' => $this->request->getPost('tipo') ?: 'usuario',
            'ativo' => (int) ($this->request->getPost('ativo') ?? 1),
        ];

        $this->model->insert($dados);

        return redirect()->to('/usuarios')->with('sucesso', 'Usuário cadastrado com sucesso.');
    }

    public function editar($id)
    {
        $usuario = $this->model->find($id);
        if (! $usuario) {
            return redirect()->to('/usuarios')->with('erros', 'Usuário não encontrado.');
        }

        if (! $this->isSuperAdmin() && (int) $this->usuarioAtualId() !== (int) $id) {
            return redirect()->to('/produtos')->with('erros', 'Sem permissão.');
        }

        return view('pages/usuarios/form', ['usuario' => $usuario]);
    }

    public function atualizar($id)
    {
        $usuario = $this->model->find($id);
        if (! $usuario) {
            return redirect()->to('/usuarios')->with('erros', 'Usuário não encontrado.');
        }

        if (! $this->isSuperAdmin() && (int) $this->usuarioAtualId() !== (int) $id) {
            return redirect()->to('/produtos')->with('erros', 'Sem permissão.');
        }

        $email = $this->request->getPost('email');
        if (! $this->validarEmailUnico($email, $id)) {
            return redirect()->back()->withInput()->with('erros', 'Este e-mail já está cadastrado.');
        }

        $dados = [
            'nome' => $this->request->getPost('nome'),
            'email' => $email,
        ];

        if ($this->isSuperAdmin()) {
            $dados['tipo'] = $this->request->getPost('tipo') ?: $usuario['tipo'];
            $dados['ativo'] = (int) ($this->request->getPost('ativo') ?? $usuario['ativo'] ?? 1);
        }

        $senha = $this->request->getPost('senha');
        if (! empty($senha)) {
            $dados['senha_hash'] = password_hash($senha, PASSWORD_DEFAULT);
        }

        $this->model->update($id, $dados);

        if ($this->isSuperAdmin()) {
            return redirect()->to('/usuarios')->with('sucesso', 'Usuário atualizado com sucesso.');
        }

        session()->set('usuario', $this->model->find($id));

        return redirect()->to('/meu-perfil')->with('sucesso', 'Dados atualizados com sucesso.');
    }

    public function toggleStatus($id)
    {
        $permissao = $this->verificarPermissaoSuperAdmin();
        if ($permissao) {
            return $permissao;
        }

        $usuario = $this->model->find($id);
        if (! $usuario) {
            return redirect()->to('/usuarios')->with('erros', 'Usuário não encontrado.');
        }

        $novoStatus = ((int) ($usuario['ativo'] ?? 1) === 1) ? 0 : 1;
        $this->model->update($id, ['ativo' => $novoStatus]);

        $mensagem = $novoStatus === 1 ? 'Usuário desbloqueado com sucesso.' : 'Usuário bloqueado com sucesso.';

        return redirect()->to('/usuarios')->with('sucesso', $mensagem);
    }

    public function meuPerfil()
    {
        if (! session()->get('logado')) {
            return redirect()->to('/login');
        }

        $usuario = $this->model->find($this->usuarioAtualId());

        return view('pages/usuarios/perfil', ['usuario' => $usuario]);
    }

    public function atualizarMeuPerfil()
    {
        if (! session()->get('logado')) {
            return redirect()->to('/login');
        }

        $id = $this->usuarioAtualId();
        if (! $id) {
            return redirect()->to('/login');
        }

        return $this->atualizar($id);
    }

    public function recuperarSenha()
    {
        return view('pages/auth/recuperar_senha');
    }

    public function processarRecuperacao()
    {
        $email = $this->request->getPost('email');
        $usuario = $this->model->where('email', $email)->first();

        if (! $usuario) {
            return redirect()->back()->with('erros', 'E-mail não encontrado no sistema');
        }

        $token = bin2hex(random_bytes(50));
        $dataExpiracao = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $this->model->update($usuario['id'], [
            'reset_token' => $token,
            'reset_token_date' => $dataExpiracao,
        ]);

        $this->enviarEmailRecuperacao($email, $token);

        return redirect()->to('/login')->with('sucesso', 'Link de recuperação enviado para seu e-mail. Verifique a caixa de entrada.');
    }

    private function enviarEmailRecuperacao($email, $token)
    {
        $emailService = \Config\Services::email();

        $link = base_url() . 'redefinir-senha/' . $token;

        $emailService->setFrom('noreply@sistema.com', 'Sistema de Recuperação');
        $emailService->setTo($email);
        $emailService->setSubject('Recuperação de Senha');

        $corpo = "
            <h2>Recuperação de Senha</h2>
            <p>Você solicitou uma recuperação de senha. Clique no link abaixo para redefinir sua senha:</p>
            <p><a href='" . $link . "'>Clique aqui para redefinir sua senha</a></p>
            <p>Este link expira em 1 hora.</p>
            <p>Se você não solicitou esta recuperação, ignore este e-mail.</p>
        ";

        $emailService->setMessage($corpo);
        $emailService->send();
    }

    public function redefinirSenha($token)
    {
        $usuario = $this->model->where('reset_token', $token)->first();

        if (! $usuario) {
            return view('pages/auth/redefinir_senha', [
                'erro' => 'Token inválido ou expirado.',
            ]);
        }

        $dataAtual = date('Y-m-d H:i:s');
        if ($dataAtual > $usuario['reset_token_date']) {
            return view('pages/auth/redefinir_senha', [
                'erro' => 'Token expirado. Solicite uma nova recuperação de senha.',
            ]);
        }

        return view('pages/auth/redefinir_senha', [
            'token' => $token,
        ]);
    }

    public function processarRedefinicao()
    {
        $token = $this->request->getPost('token');
        $senha = $this->request->getPost('senha');
        $confirmarSenha = $this->request->getPost('confirmar_senha');

        if ($senha !== $confirmarSenha) {
            return redirect()->back()->with('erros', 'As senhas não coincidem.')->withInput();
        }

        $usuario = $this->model->where('reset_token', $token)->first();

        if (! $usuario) {
            return redirect()->to('/login')->with('erros', 'Token inválido.');
        }

        $dataAtual = date('Y-m-d H:i:s');
        if ($dataAtual > $usuario['reset_token_date']) {
            return redirect()->to('/login')->with('erros', 'Token expirado. Solicite uma nova recuperação de senha.');
        }

        $this->model->update($usuario['id'], [
            'senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
            'reset_token' => null,
            'reset_token_date' => null,
        ]);

        return redirect()->to('/login')->with('sucesso', 'Senha redefinida com sucesso. Faça o login com sua nova senha.');
    }
}