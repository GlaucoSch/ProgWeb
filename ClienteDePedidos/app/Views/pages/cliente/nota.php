<!-- Esta página estende um template e define o conteúdo a ser exibido. -->
<?= $this->extend('templates/public') ?>

<?= $this->section('title') ?>Pedido<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-center mb-4">
                    <span class="badge bg-success">Pedido confirmado</span>
                    <h2 class="mt-2 mb-1">Pedido #<?= esc($pedido['id']) ?></h2>
                    <p class="text-muted mb-0">Status: <?= esc($pedido['status'] ?? 'novo') ?></p>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="text-center">Qtd.</th>
                                <th class="text-end">Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($itens as $item): ?>
                                <tr>
                                    <td>
                                        <?= esc($item['produto']['nome'] ?? 'Produto') ?>
                                    </td>
                                    <td class="text-center"><?= (int) $item['quantidade'] ?></td>
                                    <td class="text-end">R$ <?= number_format((float) $item['subtotal'], 2, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-3">
                    <span class="fw-bold">Total</span>
                    <span class="fw-bold fs-5">R$ <?= number_format((float) $total, 2, ',', '.') ?></span>
                </div>
                <div class="text-center mt-4">
                    <a href="<?= site_url('cardapio') ?>" class="btn btn-primary">Novo pedido</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
