<!-- Esta página estende um template e define o conteúdo a ser exibido. -->
<?= $this->extend('templates/admin') ?>

<?= $this->section('title') ?>Produtos<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Produtos</h1>
        <p class="text-muted mb-0">Visualize o estoque, filtros de categoria e datas, e controle as informações do produto.</p>
    </div>
    <a href="<?= site_url('produtos/novo') ?>" class="btn btn-primary">Novo Produto</a>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-4">
        <!-- formulário HTML usado para enviar dados ao servidor -->

            <div class="col-12 col-md-4">
                <label class="form-label">Categorias:</label>
                <select name="categoria" class="form-select">
                    <option value="all" <?= ($categoria ?? 'all') === 'all' ? 'selected' : '' ?>>Todos</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= esc($cat) ?>" <?= ($categoria ?? '') === $cat ? 'selected' : '' ?>><?= esc($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Intervalo de datas</label>
                <div class="d-flex gap-2">
                        <input type="date" name="data_inicio" class="form-control" value="<?= esc($dataInicio ?? $data_inicio ?? '') ?>">
                        <input type="date" name="data_fim" class="form-control" value="<?= esc($dataFim ?? $data_fim ?? '') ?>">
            <div class="col-12 col-md-4">
                <label class="form-label">Filtrar</label>
                <input type="search" name="busca" class="form-control" placeholder="Buscar produto" value="<?= esc($busca ?? '') ?>">
            </div>

            <div class="col-12 col-md-8 d-flex flex-wrap align-items-center gap-2">
                <button type="submit" name="periodo" value="7" class="btn btn-outline-secondary">Últimos 7 dias</button>
                <button type="submit" name="periodo" value="all" class="btn btn-outline-secondary">Desde sempre</button>
                <a href="<?= site_url('produtos') ?>" class="btn btn-outline-secondary">⟳</a>
            </div>

            <div class="col-12 col-md-4 text-md-end">
                <label class="form-label">Mostrar</label>
                <select name="perPage" class="form-select d-inline-block w-auto">
                    <?php foreach ([10, 25, 50, 100] as $option): ?>
                        <option value="<?= $option ?>" <?= ($perPage ?? 10) == $option ? 'selected' : '' ?>><?= $option ?></option>
                    <?php endforeach; ?>
                </select>
                registros por página.
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Produto</th>
                        <th>Categoria</th>
                        <th>Disponível</th>
                        <th>Stock atual</th>
                        <th>Quantidade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($produtos)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Nenhum produto encontrado.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?= esc($produto['imagem_url']) ?>" alt="<?= esc($produto['nome']) ?>" width="64" height="64" class="rounded-3 border">
                                        <div>
                                            <a href="<?= site_url('produtos/editar/' . $produto['id']) ?>" class="fw-semibold text-decoration-none"><?= esc($produto['nome']) ?></a>
                                        </div>
                                    </div>
                                </td>
                                <td><?= esc($produto['categoria']) ?></td>
                                <td>
                                    <?php if (!empty($produto['disponivel']) && (int) $produto['disponivel'] === 1): ?>
                                        <span class="badge rounded-pill bg-success">✔</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-danger">✕</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= number_format((float) ($produto['estoque'] ?? 0), 0, ',', '.') ?></td>
                                <td><?= number_format((float) ($produto['estoque_limite'] ?? 0), 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($pager)): ?>
            <div class="mt-4">
                <?= $pager->links() ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
