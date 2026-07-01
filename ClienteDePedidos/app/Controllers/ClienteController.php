<?php

namespace App\Controllers;

use App\Models\PedidoModel;
use App\Models\PedidoProdutoModel;
use App\Models\ProdutoModel;

class ClienteController extends BaseController
{
    protected ProdutoModel $produtoModel;
    protected PedidoModel $pedidoModel;
    protected PedidoProdutoModel $pedidoProdutoModel;

    public function __construct()
    {
        $this->produtoModel = new ProdutoModel();
        $this->pedidoModel = new PedidoModel();
        $this->pedidoProdutoModel = new PedidoProdutoModel();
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

    public function index(): string
    {
        return view('pages/cliente/index');
    }

    public function produtos()
    {
        if (! session()->get('logado')) {
            return redirect()->to(site_url('login'))->with('erros', 'Faça login para acessar o cardápio.');
        }

        $produtos = $this->produtoModel->orderBy('categoria', 'ASC')->findAll();
        $categorias = [];

        foreach ($produtos as &$produto) {
            $produto['imagem_url'] = $this->montarUrlImagemDoBanco($produto['foto'] ?? null);

            $categoria = $produto['categoria'] ?? 'Outros';
            if (!in_array($categoria, $categorias, true)) {
                $categorias[] = $categoria;
            }
        }

        unset($produto);

        return view('pages/cliente/produtos', [
            'produtos' => $produtos,
            'categorias' => $categorias,
        ]);
    }

    public function carrinho()
    {
        if (! session()->get('logado')) {
            return redirect()->to(site_url('login'))->with('erros', 'Faça login para acessar o carrinho.');
        }

        return view('pages/cliente/carrinho');
    }

    public function checkout()
    {
        if (! session()->get('logado')) {
            return redirect()->to(site_url('login'))->with('erros', 'Faça login para finalizar o pedido.');
        }

        return view('pages/cliente/checkout');
    }

    public function nota($id)
    {
        if (! session()->get('logado')) {
            return redirect()->to(site_url('login'))->with('erros', 'Faça login para visualizar o pedido.');
        }

        $pedido = $this->pedidoModel->find($id);

        if (empty($pedido)) {
            return redirect()->to(site_url('cardapio'))->with('erro', 'Pedido não encontrado.');
        }

        $itens = $this->pedidoProdutoModel->where('id_pedido', $id)->findAll();
        $total = 0;

        foreach ($itens as &$item) {
            $produto = $this->produtoModel->find($item['id_produto']);
            $item['produto'] = $produto;
            $item['subtotal'] = (float) $item['quantidade'] * (float) $item['preco_unitario'];
            $total += $item['subtotal'];
        }

        return view('pages/cliente/nota', [
            'pedido' => $pedido,
            'itens' => $itens,
            'total' => $total,
        ]);
    }

    public function consumo()
    {
        if (! session()->get('logado')) {
            return redirect()->to(site_url('login'))->with('erros', 'Faça login para acessar o painel de consumo.');
        }

        $status = $this->request->getGet('status') ?? '';
        $categoria = $this->request->getGet('categoria') ?? '';
        $dataInicio = $this->request->getGet('data_inicio') ?? '';
        $dataFim = $this->request->getGet('data_fim') ?? '';
        $periodo = $this->request->getGet('periodo') ?? '';
        $porPagina = (int) ($this->request->getGet('por_pagina') ?? 10);
        $busca = $this->request->getGet('busca') ?? '';

        $query = $this->pedidoModel;

        if (!empty($status)) {
            $query = $query->where('status', $status);
        }

        if (!empty($dataInicio)) {
            $query = $query->where('DATE(created_at) >=', $dataInicio);
        }

        if (!empty($dataFim)) {
            $query = $query->where('DATE(created_at) <=', $dataFim);
        }

        if ($periodo === '7') {
            $query = $query->where('DATE(created_at) >=', date('Y-m-d', strtotime('-7 days')));
        }

        if ($periodo === 'all') {
            $dataInicio = '';
            $dataFim = '';
        }

        $pedidos = $query->orderBy('created_at', 'DESC')->findAll();

        $consumoPorProduto = [];
        $consumoPorCategoria = [];
        $totalGeral = 0;

        foreach ($pedidos as &$pedido) {
            $itens = $this->pedidoProdutoModel->where('id_pedido', $pedido['id'])->findAll();
            $subtotal = 0;

            foreach ($itens as $item) {
                $produto = $this->produtoModel->find($item['id_produto']);
                $item['produto'] = $produto;
                $item['subtotal'] = (float) $item['quantidade'] * (float) $item['preco_unitario'];
                $subtotal += $item['subtotal'];

                if (! empty($produto)) {
                    $prodId = $produto['id'];
                    $consumoPorProduto[$prodId]['id'] = $prodId;
                    $consumoPorProduto[$prodId]['nome'] = $produto['nome'];
                    $consumoPorProduto[$prodId]['foto'] = $produto['foto'] ?? null;
                    $consumoPorProduto[$prodId]['imagem_url'] = $this->montarUrlImagemDoBanco($produto['foto'] ?? null);
                    $consumoPorProduto[$prodId]['categoria'] = $produto['categoria'] ?? 'Sem categoria';
                    $consumoPorProduto[$prodId]['estoque'] = $produto['estoque'] ?? 0;
                    $consumoPorProduto[$prodId]['disponivel'] = ($produto['estoque'] ?? 0) > 0;
                    $consumoPorProduto[$prodId]['quantidade'] = ($consumoPorProduto[$prodId]['quantidade'] ?? 0) + (int) $item['quantidade'];

                    $categoriaNome = $produto['categoria'] ?? 'Sem categoria';
                    $consumoPorCategoria[$categoriaNome] = ($consumoPorCategoria[$categoriaNome] ?? 0) + (int) $item['quantidade'];
                }
            }

            $pedido['itens'] = $itens;
            $pedido['subtotal'] = $subtotal;
            $totalGeral += $subtotal;
        }

        $topProdutos = array_values(array_filter($consumoPorProduto, function ($produto) use ($busca, $categoria) {
            if (! empty($busca) && stripos($produto['nome'], $busca) === false) {
                return false;
            }
            if (! empty($categoria) && $produto['categoria'] !== $categoria) {
                return false;
            }
            return true;
        }));

        usort($topProdutos, function ($a, $b) {
            return $b['quantidade'] <=> $a['quantidade'];
        });

        $topProdutos = array_slice($topProdutos, 0, max(1, $porPagina));

        arsort($consumoPorCategoria);
        $categorias = array_keys($consumoPorCategoria);

        $stats = [
            'totalPedidos' => count($pedidos),
            'totalReceitaGeral' => $totalGeral,
            'statusCounts' => [],
        ];

        foreach ($pedidos as $pedido) {
            $st = $pedido['status'] ?? 'pendente';
            $stats['statusCounts'][$st] = ($stats['statusCounts'][$st] ?? 0) + 1;
        }

        return view('pages/cliente/consumo', [
            'pedidos' => $pedidos,
            'stats' => $stats,
            'filtros' => [
                'status' => $status,
                'categoria' => $categoria,
                'data_inicio' => $dataInicio,
                'data_fim' => $dataFim,
                'periodo' => $periodo,
                'por_pagina' => $porPagina,
                'busca' => $busca,
            ],
            'categorias' => $categorias,
            'topProdutos' => $topProdutos,
        ]);
    }

    public function relatorioTotem()
    {
        if (! session()->get('logado')) {
            return redirect()->to(site_url('login'))->with('erros', 'Faça login para acessar o relatório de pedidos.');
        }

        $usuario = session()->get('usuario');
        $emailUsuario = trim($usuario['email'] ?? '');
        $isSuperAdmin = ($usuario['tipo'] ?? '') === 'super_admin';

        $query = $this->pedidoModel->orderBy('created_at', 'DESC');
        if (! $isSuperAdmin && $emailUsuario !== '') {
            $query = $query->where('email', $emailUsuario);
        }

        $pedidos = $query->findAll();

        $totens = [];

        foreach ($pedidos as $pedido) {
            $emailPedido = trim($pedido['email'] ?? '');
            $chave = $emailPedido !== '' ? $emailPedido : 'sem-email';

            if (! isset($totens[$chave])) {
                $totens[$chave] = [
                    'email' => $chave,
                    'nome' => $chave,
                    'quantidade' => 0,
                    'valor_total' => 0,
                    'pedidos' => [],
                ];
            }

            $itens = $this->pedidoProdutoModel->where('id_pedido', $pedido['id'])->findAll();
            $subtotal = 0;

            foreach ($itens as $item) {
                $subtotal += (float) $item['quantidade'] * (float) $item['preco_unitario'];
            }

            $totens[$chave]['quantidade'] += 1;
            $totens[$chave]['valor_total'] += $subtotal;
            $totens[$chave]['pedidos'][] = [
                'pedido' => $pedido,
                'itens' => $itens,
                'subtotal' => $subtotal,
            ];
        }

        usort($totens, function ($a, $b) {
            return $b['valor_total'] <=> $a['valor_total'];
        });

        return view('pages/cliente/relatorio_totem', [
            'totens' => $totens,
            'usuarioAtual' => $usuario,
            'superAdmin' => $isSuperAdmin,
        ]);
    }

    public function vendas()
    {
        if (! session()->get('logado')) {
            return redirect()->to(site_url('login'))->with('erros', 'Faça login para acessar o painel de vendas.');
        }

        $categoria = $this->request->getGet('categoria') ?? '';
        $dataInicio = $this->request->getGet('data_inicio') ?? '';
        $dataFim = $this->request->getGet('data_fim') ?? '';
        $periodo = $this->request->getGet('periodo') ?? '7';
        $porPagina = (int) ($this->request->getGet('por_pagina') ?? 10);
        $busca = $this->request->getGet('busca') ?? '';

        if ($periodo === '7') {
            $dataFim = date('Y-m-d');
            $dataInicio = date('Y-m-d', strtotime('-6 days'));
        }

        if ($periodo === 'interval' && (empty($dataInicio) || empty($dataFim))) {
            $dataFim = date('Y-m-d');
            $dataInicio = date('Y-m-d', strtotime('-6 days'));
        }

        $query = $this->pedidoModel;
        if (!empty($dataInicio)) {
            $query = $query->where('DATE(created_at) >=', $dataInicio);
        }
        if (!empty($dataFim)) {
            $query = $query->where('DATE(created_at) <=', $dataFim);
        }

        $pedidos = $query->orderBy('created_at', 'DESC')->findAll();

        $vendasPorDia = [];
        $consumoPorProduto = [];
        $totalGeral = 0;
        $totalItens = 0;

        foreach ($pedidos as &$pedido) {
            $itens = $this->pedidoProdutoModel->where('id_pedido', $pedido['id'])->findAll();
            $subtotal = 0;
            $dataPedido = date('Y-m-d', strtotime($pedido['created_at'] ?? now()));

            foreach ($itens as $item) {
                $quantidade = (int) $item['quantidade'];
                $valorItem = $quantidade * (float) $item['preco_unitario'];
                $subtotal += $valorItem;
                $totalItens += $quantidade;

                $produto = $this->produtoModel->find($item['id_produto']);
                if (! empty($produto)) {
                    $prodId = $produto['id'];
                    $consumoPorProduto[$prodId]['id'] = $prodId;
                    $consumoPorProduto[$prodId]['nome'] = $produto['nome'];
                    $consumoPorProduto[$prodId]['quantidade'] = ($consumoPorProduto[$prodId]['quantidade'] ?? 0) + $quantidade;
                    $consumoPorProduto[$prodId]['receita'] = ($consumoPorProduto[$prodId]['receita'] ?? 0) + $valorItem;
                    $consumoPorProduto[$prodId]['categoria'] = $produto['categoria'] ?? 'Sem categoria';
                }
            }

            $pedido['subtotal'] = $subtotal;
            $pedido['itens'] = $itens;
            $totalGeral += $subtotal;
            $vendasPorDia[$dataPedido] = ($vendasPorDia[$dataPedido] ?? 0) + $subtotal;
        }

        if (!empty($dataInicio) && !empty($dataFim)) {
            $fim = new \DateTime($dataFim);
            $inicio = new \DateTime($dataInicio);
            $interval = new \DateInterval('P1D');
            $period = new \DatePeriod($inicio, $interval, $fim->modify('+1 day'));

            $vendasPorDiaIntervalo = [];
            foreach ($period as $data) {
                $key = $data->format('Y-m-d');
                $vendasPorDiaIntervalo[$key] = $vendasPorDia[$key] ?? 0;
            }
            $vendasPorDia = $vendasPorDiaIntervalo;
        }

        ksort($vendasPorDia);

        $produtosTabela = array_filter($consumoPorProduto, function ($produto) use ($busca, $categoria) {
            if (! empty($busca) && stripos($produto['nome'], $busca) === false) {
                return false;
            }
            if (! empty($categoria) && $produto['categoria'] !== $categoria) {
                return false;
            }
            return true;
        });

        usort($produtosTabela, function ($a, $b) {
            return $b['quantidade'] <=> $a['quantidade'];
        });

        $topProdutos = array_slice(array_values($produtosTabela), 0, max(1, $porPagina));

        $stats = [
            'totalPedidos' => count($pedidos),
            'totalReceitaGeral' => $totalGeral,
            'totalItensVendidos' => $totalItens,
            'mediaPorPedido' => count($pedidos) ? ($totalGeral / count($pedidos)) : 0,
        ];

        return view('pages/cliente/vendas', [
            'pedidos' => $pedidos,
            'stats' => $stats,
            'filtros' => [
                'categoria' => $categoria,
                'data_inicio' => $dataInicio,
                'data_fim' => $dataFim,
                'periodo' => $periodo,
                'por_pagina' => $porPagina,
                'busca' => $busca,
            ],
            'categorias' => array_unique(array_column($consumoPorProduto, 'categoria')),
            'topProdutos' => $topProdutos,
            'datasVenda' => array_keys($vendasPorDia),
            'valoresVenda' => array_values($vendasPorDia),
        ]);
    }
}