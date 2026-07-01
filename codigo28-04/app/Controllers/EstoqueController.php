<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EstoqueModel;
use App\Models\ProdutoModel;


class EstoqueController extends BaseController
{
    protected ProdutoModel $produtoModel;
    protected EstoqueModel $estoqueModel;

    public function __construct()
    {
        $this->produtoModel = new ProdutoModel();
        $this->estoqueModel = new EstoqueModel();
    }


    public function index()
    {
       $produtos = $this->produtoModel->findAll();

        return view('pages/estoques/index', [
            'produtos' => $produtos,
           
        ]);

    }

    //carregar o formulario para adicionar ao estoque
    //recebe o id do produto para o qual queremos adicionar ao estoque
    //busca o produto no banco de dados para exibir as informações no formulário
    //retorna a view do formulário de adição ao estoque, passando os dados do produto

    public function adicionar($id){
        $produto = $this->produtoModel->find($id);

        if (empty($produto)) {
            return redirect()->to(site_url('estoque'));
        }

        return view('pages/estoques/adicionar', [
            'produto' => $produto
        ]);
    }
// funcao que recebe os dados do formulario de adição ao estoque, salva a movimentação no banco de dados e redireciona para a página de estoque
    public function salvar(){
        $dados = [
            'id_produto' => $this->request->getPost('id_produto'),
            'quantidade' => $this->request->getPost('quantidade'),
            'fornecedor' => $this->request->getPost('fornecedor'),
            'observacao' => $this->request->getPost('observacao'),
            'tipo' => $this->request->getPost('tipo')
        ];
        //salvar na tabela de estoque
        $this->estoqueModel->insert($dados);

        //atualizar a quantidade do produto na tabela de produtos
        $produto = $this->produtoModel->find($dados['id_produto']);
        
        //atualizacao do estoque no produto
        //verificar o tipo da movimentação (entrada ou saída) para atualizar o estoque corretamente
        if($dados['tipo'] == 'entrada'){
            $produto['estoque'] = $produto['estoque'] + $dados['quantidade'];
        
            }else if($dados['tipo'] == 'saida'){

            $produto['estoque'] = $produto['estoque'] - $dados['quantidade'];
        }
        else{
         $produto['estoque'] = $produto['estoque'];
        }

        $this->produtoModel->update($dados['id_produto'], $produto);
      
        return redirect()->to(site_url('estoque'));
    }

    //carregar o formulario para editar a quantidade de estoque
    public function editar($id){
        $produto = $this->produtoModel->find($id);

        if (empty($produto)) {
            return redirect()->to(site_url('estoque'));
        }

        return view('pages/estoques/editar', [
            'produto' => $produto
        ]);
    }

    //salvar a quantidade de estoque editada
    public function atualizarEstoque(){
        $id_produto = $this->request->getPost('id_produto');
        $quantidade = $this->request->getPost('quantidade');

        $produto = $this->produtoModel->find($id_produto);

        if (empty($produto)) {
            return redirect()->to(site_url('estoque'))->with('erros', 'Produto não encontrado');
        }

        //atualizar apenas o estoque do produto
        $this->produtoModel->update($id_produto, ['estoque' => $quantidade]);

        return redirect()->to(site_url('estoque'))->with('sucesso', 'Quantidade de estoque atualizada com sucesso');
    }

}