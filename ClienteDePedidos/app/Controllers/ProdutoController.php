<?php

namespace App\Controllers;

use App\Controllers\BaseController;


use App\Models\ProdutoModel;

class ProdutoController extends BaseController
{

    protected ProdutoModel $model;

    public function __construct()
    {
        $this->model = new ProdutoModel();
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

    //Listar todos os produtos
    public function index(): string
    {
        $this->verificarLogin();

        $busca = $this->request->getGet('busca');
        $preco = $this->request->getGet('preco');
        $categoria = $this->request->getGet('categoria');
        $dataInicio = $this->request->getGet('data_inicio');
        $dataFim = $this->request->getGet('data_fim');
        $periodo = $this->request->getGet('periodo');
        $perPage = (int) $this->request->getGet('perPage') ?: 10;

        if ($periodo === '7') {
            $dataFim = date('Y-m-d');
            $dataInicio = date('Y-m-d', strtotime('-7 days'));
        } elseif ($periodo === 'all') {
            $dataInicio = '';
            $dataFim = '';
        }

        if ($busca) {
            $this->model->like('nome', $busca);
        }

        if (!empty($categoria) && $categoria !== 'all') {
            $this->model->where('categoria', $categoria);
        }

        if (!empty($dataInicio)) {
            $this->model->where('created_at >=', $dataInicio . ' 00:00:00');
        }

        if (!empty($dataFim)) {
            $this->model->where('created_at <=', $dataFim . ' 23:59:59');
        }

        if (!empty($preco)) {
            if ($preco === 'baixo') {
                $this->model->where('preco <', 5);
            } elseif ($preco === 'medio') {
                $this->model->where('preco >=', 5)->where('preco <=', 10);
            } elseif ($preco === 'alto') {
                $this->model->where('preco >', 10);
            }
        }

        $produtos = $this->model->paginate($perPage);
        $categorias = (new ProdutoModel())->select('categoria')->distinct()->orderBy('categoria', 'ASC')->findAll();
        $categorias = array_column($categorias, 'categoria');

        foreach ($produtos as &$produto) {
            $produto['imagem_url'] = $this->montarUrlImagemDoBanco($produto['foto'] ?? null);
        }
        unset($produto);

        return view(
            'pages/produtos/index',
            [
                'titulo' => 'Lista de produtos',
                'produtos' => $produtos,
                'pager'   => $this->model->pager,
                'busca'   => $busca,
                'categoria' => $categoria,
                'categorias' => $categorias,
                'perPage' => $perPage,
                'preco' => $preco,
            ]
        );
    }


    public function novo(): string
    {
        return view('pages/produtos/cadastro', [
            'titulo' => 'Novo Produto',
            'produto' => null,
        ]);
    }

    //salva um novo produto
    public function salvar()
    {


        $dados = [
            'nome'      => $this->request->getPost('nome'),
            'preco'     => $this->request->getPost('preco'),
            'categoria' => $this->request->getPost('categoria'),
        ];

        $regrasFoto = [
            'foto'  => 'is_image[foto]'
                . '|mime_in[foto,image/jpeg,image/png,image/gif]'
                . '|ext_in[foto,jpg,jpeg,png,webp]'
                . '|max_size[foto,2048]'
        ];

        $erros = [];

        if (!$this->model->validate($dados)) {
            $erros = array_merge($erros, $this->model->errors());
        }

        if (! $this->validate($regrasFoto)) {
            $erros = array_merge($erros, $this->validator->getErrors());
        }

        if (! empty($erros)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $erros);
        }


        $foto = $this->request->getFile('foto');

        if ($foto && $foto->isValid()) {

            $nomeFotoRandomico = $foto->getRandomName();

            $foto->move(FCPATH . 'uploads/produtos', $nomeFotoRandomico);

            $dados = [
                'nome'      => $this->request->getPost('nome'),
                'preco'     => $this->request->getPost('preco'),
                'categoria' => $this->request->getPost('categoria'),
                'foto'      => $nomeFotoRandomico,
            ];
        }

        if (! $this->model->insert($dados)) {
            unlink(FCPATH . 'uploads/produtos/' . $nomeFotoRandomico);
            return redirect()->back()->withInput()
                ->with('errors', $this->model->errors());
        }

        return redirect()->to(site_url('produtos'));
    }




    //abre a página de edição
    public function editar(int $id): string
    {

        $produto = $this->model->find($id);

        return view('pages/produtos/editar', [
            'titulo' => 'Editar Produto',
            'produto' => $produto
        ]);
    }


    //atualiza um produto
    public function atualizar(int $id)
    {
        $dados = [
            'nome'      => $this->request->getPost('nome'),
            'preco'     => $this->request->getPost('preco'),
            'categoria' => $this->request->getPost('categoria'),
        ];

        if (! $this->model->update($id, $dados)) {
            return view('pages/produtos/editar', [
                'titulo' => 'Editar Produto',
                'produto' => $this->model->find($id),
                'errors' => $this->model->errors(),
            ]);
            // return redirect()->back()->withInput()
            // ->with('errors', $this->model->errors());
        }
        return redirect()->to(site_url('produtos'));
    }


    public function excluir(int $id): \CodeIgniter\HTTP\RedirectResponse
    { 
        $produto = $this->model->find($id);
        
        if (! empty($produto['foto'])) {
            $caminho = FCPATH . 'uploads/produtos/' . $produto['foto'];
            if (file_exists($caminho)) {
                unlink($caminho);
            }
        }

        $this->model->delete($id);
        return redirect()->to(site_url('produtos'));
    }
}
