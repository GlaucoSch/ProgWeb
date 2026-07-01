<!-- Esta página estende um template e define o conteúdo a ser exibido. -->
<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1">Usuários</h1>
        <p class="text-muted mb-0">Gerencie acessos, perfis e status dos colaboradores.</p>
    </div>
    <a href="<?= site_url('usuarios/novo') ?>" class="btn btn-primary">
        <i class="bi bi-person-plus"></i> Novo usuário
    </a>
</div>

<?php if (session()->getFlashdata('sucesso')): ?>
    <div class="alert alert-success rounded-3"><?= esc(session()->getFlashdata('sucesso')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('erros')): ?>
    <div class="alert alert-danger rounded-3"><?= esc(session()->getFlashdata('erros')) ?></div>
<?php endif; ?>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Tipo</th>
                        <th>Status</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc($usuario['nome'] ?? '') ?></div>
                            </td>
                            <td><?= esc($usuario['email']) ?></td>
                            <td>
                                <?php
                                    $tipo = $usuario['tipo'] ?? 'usuario';
                                    $badgeClass = $tipo === 'super_admin' ? 'bg-dark' : ($tipo === 'admin' ? 'bg-primary' : 'bg-secondary');
                                ?>
                                <span class="badge rounded-pill <?= $badgeClass ?>"><?= esc(ucfirst(str_replace('_', ' ', $tipo))) ?></span>
                            </td>
                            <td>
                                <?php if (!empty($usuario['ativo']) && (int) $usuario['ativo'] === 1): ?>
                                    <span class="badge bg-success-subtle text-success">Ativo</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger">Bloqueado</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= site_url('usuarios/editar/' . $usuario['id']) ?>" class="btn btn-sm btn-outline-primary me-2">Editar</a>
                                <a href="<?= site_url('usuarios/toggle-status/' . $usuario['id']) ?>" class="btn btn-sm btn-outline-warning">
                                    <?= (!empty($usuario['ativo']) && (int) $usuario['ativo'] === 1) ? 'Bloquear' : 'Desbloquear' ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
