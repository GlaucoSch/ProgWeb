<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\PedidoModel;
use App\Models\PedidoProdutoModel;
use App\Models\ProdutoModel;
use CodeIgniter\API\ResponseTrait;
use Config\Database;

class ApiController extends BaseController
{
    use ResponseTrait;

    protected ProdutoModel $produtoModel;
    protected PedidoModel $pedidoModel;
    protected PedidoProdutoModel $pedidoProdutoModel;
    protected $db;

    public function __construct()
    {
        $this->produtoModel = new ProdutoModel();
        $this->pedidoModel = new PedidoModel();
        $this->pedidoProdutoModel = new PedidoProdutoModel();
        $this->db = Database::connect();
    }

    private function montarUrlImagemDoBanco(?string $foto = null): string
    {
        if (empty($foto)) {
            return 'http://localhost/codigo28-04/uploads/produtos/no-image.svg';
        }

        $foto = trim($foto);

        if (preg_match('#^https?://#i', $foto)) {
            return $foto;
        }

        $foto = ltrim($foto, '/');
        return "http://localhost/codigo28-04/uploads/produtos/{$foto}";
    }

    public function api_status()
    {
        return $this->respond(['status' => 'ok', 'message' => 'API está disponível.']);
    }

    public function get_produtos()
    {
        $produtos = $this->produtoModel->orderBy('categoria', 'ASC')->findAll();

        foreach ($produtos as &$produto) {
            $produto['imagem_url'] = $this->montarUrlImagemDoBanco($produto['foto'] ?? null);
        }
        unset($produto);

        return $this->respond(['data' => $produtos]);
    }

    public function checkout()
    {
        $input = $this->request->getJSON(true);

        if (empty($input) || ! is_array($input)) {
            return $this->failValidationErrors('Dados JSON inválidos.');
        }

        $produtos = $input['produtos'] ?? null;
        if (empty($produtos) || ! is_array($produtos)) {
            return $this->failValidationErrors('O pedido deve conter produtos.');
        }

        $nome = trim($input['nome'] ?? '');
        $telefone = trim($input['telefone'] ?? '');
        $observacoes = trim($input['observacoes'] ?? '');

        if ($nome === '' || $telefone === '') {
            return $this->failValidationErrors('Nome e telefone são obrigatórios para finalizar o pedido.');
        }

        $emailCliente = null;
        $usuario = session()->get('usuario');
        if (! empty($usuario['email'])) {
            $emailCliente = trim($usuario['email']);
        }

        $pedidoData = [
            'status'      => $input['status'] ?? 'novo',
            'nome'        => $nome,
            'telefone'    => $telefone,
            'observacoes' => $observacoes,
            'email'       => $emailCliente,
        ];

        $this->db->transStart();

        $pedidoId = $this->pedidoModel->insert($pedidoData);
        if (! $pedidoId) {
            $this->db->transComplete();
            return $this->fail('Não foi possível criar o pedido.', 500);
        }

        $items = [];
        foreach ($produtos as $produto) {
            $produtoId = isset($produto['id_produto']) ? (int) $produto['id_produto'] : 0;
            $quantidade = isset($produto['quantidade']) ? (int) $produto['quantidade'] : 0;
            $preco = isset($produto['preco_unitario']) ? (float) $produto['preco_unitario'] : null;

            if ($produtoId <= 0 || $quantidade <= 0 || $preco === null) {
                $this->db->transComplete();
                return $this->failValidationErrors('Cada produto deve ter id_produto, quantidade e preco_unitario válidos.');
            }

            $produtoBanco = $this->produtoModel->find($produtoId);
            if (empty($produtoBanco)) {
                $this->db->transComplete();
                return $this->failNotFound('Produto não encontrado: ' . $produtoId);
            }

            $items[] = [
                'id_pedido' => $pedidoId,
                'id_produto' => $produtoId,
                'quantidade' => $quantidade,
                'preco_unitario' => $preco,
            ];
        }

        if (! $this->pedidoProdutoModel->insertBatch($items)) {
            $this->db->transComplete();
            return $this->fail('Não foi possível salvar os itens do pedido.', 500);
        }

        $this->db->transComplete();

        if (! $this->db->transStatus()) {
            return $this->fail('Não foi possível finalizar o pedido.', 500);
        }

        return $this->respondCreated([
            'id_pedido' => $pedidoId,
            'message' => 'Pedido criado com sucesso.',
        ]);
    }
}
