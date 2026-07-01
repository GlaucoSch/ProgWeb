<?= $this->extend('templates/public') ?>

<?= $this->section('title') ?>Relatório de Totens<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-1">Relatório de pedidos por totem</h3>
                <p class="text-muted mb-0">Os pedidos são agrupados pelo e-mail do usuário logado, que representa o totem.</p>
            </div>
            <span class="badge bg-primary"><?= esc($superAdmin ? 'Visão administrativa' : 'Visão do totem') ?></span>
        </div>

        <?php if (empty($totens)): ?>
            <div class="alert alert-info mb-0">Nenhum pedido encontrado para este totem.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Totem</th>
                            <th class="text-center">Pedidos</th>
                            <th class="text-end">Valor total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($totens as $totem): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($totem['email']) ?></strong>
                                </td>
                                <td class="text-center"><?= (int) $totem['quantidade'] ?></td>
                                <td class="text-end">R$ <?= number_format((float) $totem['valor_total'], 2, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>