<!-- Esta página estende um template e define o conteúdo a ser exibido. -->
<?= $this->extend('templates/public') ?>

<?= $this->section('title') ?>Painel de Consumo<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <!-- formulário HTML usado para enviar dados ao servidor -->
            <form action="<?= site_url('consumo') ?>" method="get" class="row gx-3 gy-3 align-items-end">
                <div class="col-auto d-flex align-items-center gap-2">
                    <label class="mb-0 fw-semibold">Categorias:</label>
                    <select name="categoria" class="form-select form-select-sm">
                        <option value="">Todos</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= esc($cat) ?>" <?= $filtros['categoria'] === $cat ? 'selected' : '' ?>><?= esc($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-auto d-flex flex-wrap gap-2">
                    <button type="submit" name="periodo" value="interval" class="btn btn-outline-secondary btn-sm">Intervalo de datas</button>
                    <button type="submit" name="periodo" value="7" class="btn btn-outline-secondary btn-sm">Últimos 7 dias</button>
                    <button type="submit" name="periodo" value="all" class="btn btn-outline-secondary btn-sm">Desde sempre</button>
                    <button type="submit" class="btn btn-outline-secondary btn-sm">↻</button>
                </div>

                <div class="col-12" id="intervalo-datas-row" style="<?= $filtros['periodo'] === 'interval' ? '' : 'display:none;' ?>">
                    <div class="row gx-3 gy-3">
                        <div class="col-md-3">
                            <label for="data_inicio" class="form-label">Data Início</label>
                            <input type="date" id="data_inicio" name="data_inicio" class="form-control form-control-sm" value="<?= esc($filtros['data_inicio']) ?>">
                        </div>
                        <div class="col-md-3">
                            <label for="data_fim" class="form-label">Data Fim</label>
                            <input type="date" id="data_fim" name="data_fim" class="form-control form-control-sm" value="<?= esc($filtros['data_fim']) ?>">
                        </div>
                    </div>
                </div>

                <div class="col-auto d-flex align-items-center gap-2">
                    <span class="mb-0">Mostrando</span>
                    <select name="por_pagina" class="form-select form-select-sm" style="width: auto;">
                        <?php foreach ([10, 25, 50, 100] as $valor): ?>
                            <option value="<?= $valor ?>" <?= $filtros['por_pagina'] == $valor ? 'selected' : '' ?>><?= $valor ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="mb-0">registros por página.</span>
                </div>

                <div class="col-auto ms-auto d-flex flex-column">
                    <label for="busca" class="form-label mb-1">Filtrar:</label>
                    <input type="search" id="busca" name="busca" class="form-control form-control-sm" placeholder="Buscar produto" value="<?= esc($filtros['busca']) ?>">
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Produto</th>
                        <th>Categoria</th>
                        <th class="text-center">Disponível</th>
                        <th class="text-center">Estoque atual</th>
                        <th class="text-center">Quantidade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($topProdutos)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Nenhum produto encontrado.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($topProdutos as $produto): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center overflow-hidden" style="width: 56px; height: 56px;">
                                                                    <img loading="lazy" src="<?= esc($produto['imagem_url'] ?? 'http://localhost/codigo28-04/uploads/produtos/no-image.svg') ?>" alt="<?= esc($produto['nome']) ?>" style="width:56px;height:56px;object-fit:cover;">
                                                                </div>
                                        <a href="<?= site_url('produtos/editar/' . (int) $produto['id']) ?>" class="text-decoration-none fw-semibold"><?= esc($produto['nome']) ?></a>
                                    </div>
                                </td>
                                <td><?= esc($produto['categoria']) ?></td>
                                <td class="text-center">
                                    <?php if ($produto['disponivel']): ?>
                                        <span class="badge bg-success rounded-circle p-2" style="width: 2rem; height: 2rem; display: inline-flex; align-items: center; justify-content: center;">✓</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger rounded-circle p-2" style="width: 2rem; height: 2rem; display: inline-flex; align-items: center; justify-content: center;">✕</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center"><?= (int) $produto['estoque'] ?></td>
                                <td class="text-center"><?= (int) $produto['quantidade'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- estilos personalizados para esta página -->
<style>
    .card {
        border-radius: 0.75rem;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }

    .table thead th {
        border-bottom-width: 2px;
    }

    .fw-semibold {
        font-weight: 600;
    }
</style>

<?= $this->endSection() ?>
