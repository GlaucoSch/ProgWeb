<?php
namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\UsuarioModel;

class UsuarioController extends BaseController
{
    protected UsuarioModel $model;

    public function __construct()
    {
        $this->model = new UsuarioModel();
    }

    //função para apresentar o form de cadastro
    public function cadastrar(){
        return view("pages/auth/cadastrar");
    }

    //função para receber os dados de cadastro
    public function salvarUsuario(){
        $data = [
            'email' => $this->request->getPost('email'),
            'senha_hash' => 
                password_hash(
                    $this->request->getPost('senha'),
                    PASSWORD_DEFAULT
                )
        ];

        if(!$this->model->insert($data)){
            return redirect()->back()->withInput()->with('erros', 'Erro ao salvar');
        }
        
        return redirect()->to('/login')->with('sucesso', 'Conta criada. Faça o login');

    }

    //função para apresentar o form de login
    public function login(){
        $redirect = $this->request->getGet('redirect');

        if (! empty($redirect)) {
            session()->set('redirect_after_login', $redirect);
        }

        return view('pages/auth/login', [
            'redirect' => $redirect,
        ]);
    }

    //função pra receber os dados de login
    public function autenticar(){
        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        //procurar o registro no banco
        $registro = $this->model->where('email', $email)->first();

        if($registro && password_verify($senha, $registro['senha_hash'])){
            session()->set('logado', true); //var de controle
            
            session()->set('usuario', $registro);

            $redirectTo = session()->get('redirect_after_login') ?? 'produtos';
            session()->remove('redirect_after_login');

            if ($redirectTo === 'produtos') {
                return redirect()->to('/produtos');
            }

            return redirect()->to('/' . ltrim($redirectTo, '/'));
        }
        else{
            return redirect()
            ->to('/login')
            ->with('erros', 'Credenciais inválidas')
            ->withInput();
        }
    }

    //função para logout
    public function logout(){
        session()->destroy();
        return redirect()->to('/')->with('sucesso', 'Você saiu do sistema');
    }

    //função para mostrar formulário de recuperação de senha
    public function recuperarSenha(){
        return view('pages/auth/recuperar_senha');
    }

    //função para processar a recuperação de senha
    public function processarRecuperacao(){
        $email = $this->request->getPost('email');

        //procurar o usuário pelo email
        $usuario = $this->model->where('email', $email)->first();

        if(!$usuario){
            return redirect()
                ->back()
                ->with('erros', 'E-mail não encontrado no sistema');
        }

        //gerar token único
        $token = bin2hex(random_bytes(50));
        $dataExpiracao = date('Y-m-d H:i:s', strtotime('+1 hour'));

        //salvar token e data de expiração no banco
        $this->model->update($usuario['id'], [
            'reset_token' => $token,
            'reset_token_date' => $dataExpiracao
        ]);

        //enviar email com link de recuperação
        $this->enviarEmailRecuperacao($email, $token);

        return redirect()
            ->to('/login')
            ->with('sucesso', 'Link de recuperação enviado para seu e-mail. Verifique a caixa de entrada.');
    }

    //função para enviar email de recuperação
    private function enviarEmailRecuperacao($email, $token){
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

    //função para mostrar formulário de redefinição de senha
    public function redefinirSenha($token){
        //verificar se o token é válido
        $usuario = $this->model->where('reset_token', $token)->first();

        if(!$usuario){
            return view('pages/auth/redefinir_senha', [
                'erro' => 'Token inválido ou expirado.'
            ]);
        }

        //verificar se o token não expirou
        $dataAtual = date('Y-m-d H:i:s');
        if($dataAtual > $usuario['reset_token_date']){
            return view('pages/auth/redefinir_senha', [
                'erro' => 'Token expirado. Solicite uma nova recuperação de senha.'
            ]);
        }

        return view('pages/auth/redefinir_senha', [
            'token' => $token
        ]);
    }

    //função para processar a redefinição de senha
    public function processarRedefinicao(){
        $token = $this->request->getPost('token');
        $senha = $this->request->getPost('senha');
        $confirmarSenha = $this->request->getPost('confirmar_senha');

        //verificar se as senhas coincidem
        if($senha !== $confirmarSenha){
            return redirect()
                ->back()
                ->with('erros', 'As senhas não coincidem.')
                ->withInput();
        }

        //verificar se o token é válido
        $usuario = $this->model->where('reset_token', $token)->first();

        if(!$usuario){
            return redirect()
                ->to('/login')
                ->with('erros', 'Token inválido.');
        }

        //verificar se o token não expirou
        $dataAtual = date('Y-m-d H:i:s');
        if($dataAtual > $usuario['reset_token_date']){
            return redirect()
                ->to('/login')
                ->with('erros', 'Token expirado. Solicite uma nova recuperação de senha.');
        }

        //atualizar a senha e limpar o token
        $this->model->update($usuario['id'], [
            'senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
            'reset_token' => null,
            'reset_token_date' => null
        ]);

        return redirect()
            ->to('/login')
            ->with('sucesso', 'Senha redefinida com sucesso. Faça o login com sua nova senha.');
    }
}