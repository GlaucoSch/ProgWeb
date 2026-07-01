<?php

namespace App\Filters;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminMiddleware implements FilterInterface
{
    private const SUPER_USER_EMAIL = 'glauco.2022005150@aluno.iffar.edu.br';
 
    public function before(RequestInterface $request, $arguments = null)
    {
        $usuario = session()->get('usuario');

        // Verificar se é super usuário
        if ($usuario && $usuario['email'] === self::SUPER_USER_EMAIL) {
            return;
        }

        // Verificar se tem permissão
        if (! $usuario || ! in_array($usuario['tipo'], $arguments)) {
            return redirect()->to('login')->with('erros', 'Sem permissão');
        }
    }
 
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        
    }
}

