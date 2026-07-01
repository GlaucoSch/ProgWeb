<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<?php /** @var array<int,array<string,mixed>> $produtos */ ?>
<?php /** @var CodeIgniter\Pager\Pager|null $pager */ ?>

<h1>Produtos</h1>

<div class="card shadow-sm">
    <div class="card-body">

        <a href='<?= site_url('produtos/novo') ?>'>Cadastrar novo Produto</a>
        <a href='<?= site_url('estoque') ?>'>Gerenciar Estoque</a>

        <?php if (!empty($produtos)) : ?>

            <!-- filtros -->
            <form method='get' action='<?= site_url('produtos') ?>' class="mb-5">
                <div class="row">
                    <div class="col-md-4">
                        <input type='text' name='busca' value='<?= esc($busca ?? '') ?>' placeholder='Buscar produto por nome...' class="form-control">
                    </div>
                    <div class="col-md-4">
                        <select name="preco" class="form-select">
                            <option value="">Todos</option>
                            <option value="baixo">Abaixo de R$ 5</option>
                            <option value="medio">Entre R$ 5 e R$ 10</option>
                            <option value="alto">Acima de R$ 10</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type='submit' class="btn btn-primary">Buscar</button>
                        <?php if (!empty($busca)): ?>
                            <a href='<?= site_url('produtos') ?>'>Limpar</a>
                        <?php endif ?>
                    </div>
            </form>

            <!-- tabela -->

            <div class="table-responsive mt-1">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Id</th>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Preço</th>
                            <th>Foto</th>
                            <th>Acoes</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto) : ?>
                            <tr>
                                <td><?= esc((string) ($produto['id'] ?? '')) ?></td>
                                <td><?= esc((string) ($produto['nome'] ?? '')) ?></td>
                                <td><?= esc((string) ($produto['categoria'] ?? 'Sem categoria')) ?></td>
                                <td>R$ <?= number_format($produto['preco'] ?? 0, 2, ',', '.') ?></td>
                                <td>
                                    <?php if (!empty($produto['foto'])): ?>
                                        <a href="<?= base_url('uploads/produtos/' . esc((string) ($produto['foto'] ?? ''))) ?>" target="_blank">
                                            <img src='<?= base_url('uploads/produtos/' . esc((string) ($produto['foto'] ?? ''))) ?>'
                                            alt='<?= esc((string) ($produto['nome'] ?? '')) ?>'
                                            style='width:60px; height:60px;'>
                                    </a>
                                    <?php else: ?>
                                        <span >Sem foto</span>
                                    <?php endif ?>
                                </td>

                                <td>
                                    <a href='<?= site_url('produtos/editar/' . $produto['id']) ?>'>Editar</a>
                                    <a href='<?= site_url('produtos/excluir/' . $produto['id']) ?>'
                                        onclick='return confirm("Excluir?")'>Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>


            <!-- PAGINAÇÃO -->
            <p>
                Pagina <?= $pager?->getCurrentPage() ?> de <?= $pager?->getPageCount() ?> - mostrando <?= count($produtos ?? []) ?>
                de <?= $pager?->getTotal() ?> registros
            </p>

            <?= $pager?->links('default', 'template_pager') ?>







        <?php else : ?>

            <div class="alert alert-warning">
                <p>Nenhum produto cadastrado.</p>
            </div>

        <?php endif; ?>

    </div>
</div>

<?= $this->endSection() ?>