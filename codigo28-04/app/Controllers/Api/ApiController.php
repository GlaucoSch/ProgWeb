<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PedidoModel;
use App\Models\PedidoProdutoModel;
use App\Models\ProdutoModel;

class ApiController extends BaseController
{
    use ResponseTrait;

    public function api_status()
    {
        return $this->respond([], 200, "Api funcionando");
    }
    
    public function get_produtos()
    {
        $produtoModel = new ProdutoModel();
        $produtos = $produtoModel->findAll();
        return $this->respond($produtos, 200);
    }

    public function checkout()
    {
        $apiKey = $this->request->getHeaderLine('apiKey');
        //vamos modificar posteriormente para que cada "cliente" tenha uma chave unica

        if (!$apiKey) {
            return $this->failUnauthorized('API Key não informada.');
        }

        if($apiKey!=env('API_KEY')){
            return $this->failUnauthorized('API Key inválida.');
        }

        $dados = $this->request->getJSON(true);

        //verifica se os dados do pedido foram informados
        if (!$dados) {
            return $this->failValidationErrors('JSON inválido.');
        }

        if (!isset($dados['produtos']) || empty($dados['produtos'])) {
            return $this->failValidationErrors('O pedido precisa ter pelo menos um produto.');
        }


        $pedidoModel = new PedidoModel();
        
        $pedidoProdutoModel = new PedidoProdutoModel();


        $db = \Config\Database::connect();

        $db->transStart();
        
        //primeiro cadastramos o pedido para termos o ID
        $idPedido = $pedidoModel->insert([
            'status' => $dados['status'] ?? 'novo'
        ]);

				//para o pedido enviado, verificamos todos os produtos enviados
        foreach ($dados['produtos'] as $produto) {
            $pedidoProdutoModel->insert([
                'id_pedido' => $idPedido,
                'id_produto' => $produto['id_produto'],
                'quantidade' => $produto['quantidade'],
                'preco_unitario' => $produto['preco_unitario']
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() == false) {
            return $this->failServerError('Erro ao cadastrar pedido.');
        }

        return $this->respondCreated([
            'status'    => true,
            'message'   => 'Pedido cadastrado com sucesso.',
            'id_pedido' => $idPedido
        ]);
    }
}
