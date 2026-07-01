<!-- estende o layout público da aplicação -->
<?= $this->extend('templates/public') ?>

<!-- define o título que aparece na aba do navegador -->
<?= $this->section('title') ?>Painel de Vendas<?= $this->endSection() ?>

<!-- início da seção principal de conteúdo desta página -->
<?= $this->section('conteudo') ?>
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <!-- formulário de filtros para atualizar as vendas exibidas -->
            <!-- formulário HTML usado para enviar dados ao servidor -->    
    <form action="" method="get" class="row gx-3 gy-3 align-items-end">
                <div class="col-md-4">
                    <!-- campo de seleção de período para filtrar as vendas -->
                    <label class="form-label mb-1">Período</label>
                    <div class="btn-group w-100" role="group">
                        <!-- botão para visualizar os últimos 7 dias -->
                        <button type="submit" name="periodo" value="7" class="btn btn-outline-secondary btn-sm <?= $filtros['periodo'] === '7' ? 'active' : '' ?>">Últimos 7 dias</button>
                        <!-- botão para visualizar todo o histórico -->
                        <button type="submit" name="periodo" value="all" class="btn btn-outline-secondary btn-sm <?= $filtros['periodo'] === 'all' ? 'active' : '' ?>">Desde sempre</button>
                        <!-- botão para habilitar intervalo de datas personalizado -->
                        <button type="submit" name="periodo" value="interval" class="btn btn-outline-secondary btn-sm <?= $filtros['periodo'] === 'interval' ? 'active' : '' ?>">Intervalo</button>
                    </div>
                </div>

                <div class="col-md-2">
                    <!-- filtro de categoria para refinar os resultados -->
                    <label class="form-label mb-1">Categoria</label>
                    <select name="categoria" class="form-select form-select-sm">
                        <option value="">Todas</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= esc($cat) ?>" <?= $filtros['categoria'] === $cat ? 'selected' : '' ?>><?= esc($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <!-- campo de busca por produto dentro das vendas -->
                    <label class="form-label mb-1">Buscar</label>
                    <input type="search" name="busca" class="form-control form-control-sm" value="<?= esc($filtros['busca']) ?>" placeholder="Produto">
                </div>

                <div class="col-md-2">
                    <!-- seleção de quantos registros serão exibidos por página -->
                    <label class="form-label mb-1">Mostrar</label>
                    <select name="por_pagina" class="form-select form-select-sm">
                        <?php foreach ([10, 25, 50, 100] as $valor): ?>
                            <option value="<?= $valor ?>" <?= $filtros['por_pagina'] == $valor ? 'selected' : '' ?>><?= $valor ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2 text-end">
                    <!-- botão para enviar o formulário de filtros -->
                    <button type="submit" class="btn btn-primary btn-sm w-100">Aplicar filtro</button>
                </div>

                <!-- campos de data aparecem apenas quando o período selecionado é intervalo -->
                <div class="col-12 <?= $filtros['periodo'] === 'interval' ? '' : 'd-none' ?>">
                    <div class="row gx-3">
                        <div class="col-md-3">
                            <label for="data_inicio" class="form-label mb-1">Data início</label>
                            <input type="date" id="data_inicio" name="data_inicio" class="form-control form-control-sm" value="<?= esc($filtros['data_inicio']) ?>">
                        </div>
                        <div class="col-md-3">
                            <label for="data_fim" class="form-label mb-1">Data fim</label>
                            <input type="date" id="data_fim" name="data_fim" class="form-control form-control-sm" value="<?= esc($filtros['data_fim']) ?>">
                        </div>
                        <div class="col-md-6 d-flex align-items-end justify-content-end">
                            <div>
                                <div class="small text-muted mb-1">Período selecionado</div>
                                <div class="fw-semibold"><?= esc($filtros['data_inicio'] ?: '----') ?> a <?= esc($filtros['data_fim'] ?: '----') ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <!-- resumo dos filtros atuais aplicados -->
                    <div class="alert alert-secondary py-2 mt-2 mb-0" role="alert">
                        <div class="row gx-3 align-items-center">
                            <div class="col-auto text-muted small">Período:</div>
                            <div class="col-auto fw-semibold">
                                <?php if ($filtros['periodo'] === '7'): ?>
                                    Últimos 7 dias
                                <?php elseif ($filtros['periodo'] === 'all'): ?>
                                    Desde sempre
                                <?php else: ?>
                                    <?= esc($filtros['data_inicio'] ?: '----') ?> até <?= esc($filtros['data_fim'] ?: '----') ?>
                                <?php endif; ?>
                            </div>
                            <?php if (! empty($filtros['categoria'])): ?>
                                <div class="col-auto text-muted small">Categoria:</div>
                                <div class="col-auto fw-semibold"><?= esc($filtros['categoria']) ?></div>
                            <?php endif; ?>
                            <?php if (! empty($filtros['busca'])): ?>
                                <div class="col-auto text-muted small">Busca:</div>
                                <div class="col-auto fw-semibold"><?= esc($filtros['busca']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- cards de destaque que mostram as principais métricas do período -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted text-uppercase small mb-2">Pedidos no período</div>
                    <div class="h3 mb-0"><?= number_format($stats['totalPedidos'], 0, ',', '.') ?></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted text-uppercase small mb-2">Receita total</div>
                    <div class="h3 mb-0">R$ <?= number_format($stats['totalReceitaGeral'], 2, ',', '.') ?></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted text-uppercase small mb-2">Itens vendidos</div>
                    <div class="h3 mb-0"><?= number_format($stats['totalItensVendidos'], 0, ',', '.') ?></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted text-uppercase small mb-2">Ticket médio</div>
                    <div class="h3 mb-0">R$ <?= number_format($stats['mediaPorPedido'], 2, ',', '.') ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <!-- cartão com gráfico de vendas por data -->
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="mb-1">Vendas por data</h5>
                            <p class="text-muted mb-0">Evolução do faturamento para o período selecionado.</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-primary">Atualizado</span>
                        </div>
                    </div>
                    <div class="flex-grow-1" style="min-height: 420px;">
                        <canvas id="chartVendas"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <!-- tabela com os produtos mais vendidos no período -->
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-1">Principais produtos</h5>
                            <p class="text-muted mb-0">Top produtos por quantidade vendida.</p>
                        </div>
                        <span class="badge bg-secondary">Top <?= count($topProdutos) ?></span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produto</th>
                                    <th class="text-end">Quantidade</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($topProdutos)): ?>
                                    <tr>
                                        <td colspan="2" class="text-center text-muted py-4">Não há produtos para exibir.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($topProdutos as $produto): ?>
                                        <tr>
                                            <td class="fw-semibold"><?= esc($produto['nome']) ?></td>
                                            <td class="text-end"><?= number_format($produto['quantidade'], 0, ',', '.') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- estilos específicos desta página de vendas -->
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
    .btn-group .btn.active {
        background-color: #0d6efd;
        color: #fff;
        border-color: #0d6efd;
    }
</style>

<!-- importa a biblioteca Chart.js usada para desenhar o gráfico -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    // seleciona o elemento canvas onde o gráfico será desenhado
    const ctxVendas = document.getElementById('chartVendas').getContext('2d');
    // dados de datas e valores recebidos do servidor em JSON
    const datasVendas = <?= json_encode($datasVenda) ?>;
    const valoresVendas = <?= json_encode($valoresVenda) ?>;

    // cria o gráfico de linha usando Chart.js
    new Chart(ctxVendas, {
        type: 'line',
        data: {
            labels: datasVendas,
            datasets: [{
                label: 'Receita',
                data: valoresVendas,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.12)',
                fill: true,
                tension: 0.25,
                pointRadius: 4,
                pointBackgroundColor: '#0d6efd',
                pointBorderColor: '#fff',
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            // formata o valor exibido no tooltip como moeda brasileira
                            return 'R$ ' + Number(context.parsed.y).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'R$ ' + Number(value).toLocaleString('pt-BR');
                        }
                    }
                }
            }
        }
    });
</script>

<!-- finaliza a seção de conteúdo desta página -->
<?= $this->endSection() ?>