<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<h1>Gestão de Estoque</h1>

<div class="card shadow-sm">
    <div class="card-body">

        <?php if (empty($produtos)): ?>
            <p>Nenhum produto encontrado.</p>
            <a href="<?= site_url('/produtos/novo') ?>">Adicionar novo Produto</a>
        <?php else: ?>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Nome do Produto</th>
                            <th>Quantidade Atual</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td><?= esc($produto['nome']) ?></td>
                                <td>
                                    <span style="font-weight: bold; color: #007bff; font-size: 1.1em;">
                                        <?= $produto['estoque'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= site_url('estoque/editar/' . $produto['id']) ?>" class="btn btn-sm btn-primary">✏️ Editar</a>
                                    <a href="<?= site_url('estoque/adicionar/' . $produto['id']) ?>" class="btn btn-sm btn-success">➕ Adicionar</a>
                                    <a href="<?= site_url('estoque/remover/' . $produto['id']) ?>" class="btn btn-sm btn-danger">➖ Remover</a>
                                  
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>

    </div>
</div>

<?= $this->endSection() ?>