<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminMiddleware implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $usuario = session()->get('usuario');

        if (! $usuario || empty($usuario['tipo'])) {
            return redirect()->to('login')->with('erros', 'Sem permissão');
        }

        if (! in_array($usuario['tipo'], $arguments ?? [], true)) {
            return redirect()->to('login')->with('erros', 'Sem permissão');
        }

        if (! empty($usuario['ativo']) && (int) $usuario['ativo'] === 0) {
            session()->destroy();

            return redirect()->to('login')->with('erros', 'Sua conta está bloqueada.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}

