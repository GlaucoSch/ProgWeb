<!-- Esta página estende um template e define o conteúdo a ser exibido. -->
<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>
<?php $usuario = $usuario ?? null; ?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <h1 class="h3 mb-1"><?= $usuario ? 'Editar usuário' : 'Novo usuário' ?></h1>
                <p class="text-muted mb-4">Preencha os dados abaixo para salvar o acesso.</p>

                <?php if (session()->getFlashdata('erros')): ?>
                    <div class="alert alert-danger rounded-3"><?= esc(session()->getFlashdata('erros')) ?></div>
                <?php endif; ?>

                <!-- formulário HTML usado para enviar dados ao servidor -->
                <form action="<?= $usuario ? site_url('usuarios/atualizar/' . $usuario['id']) : site_url('usuarios/salvar') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nome</label>
                        <input class="form-control rounded-3" name="nome" value="<?= esc($usuario['nome'] ?? old('nome')) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">E-mail</label>
                        <input class="form-control rounded-3" name="email" value="<?= esc($usuario['email'] ?? old('email')) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Senha</label>
                        <input type="password" class="form-control rounded-3" name="senha" <?= $usuario ? '' : 'required' ?>>
                        <?php if ($usuario): ?>
                            <small class="text-muted">Deixe em branco para manter a senha atual.</small>
                        <?php endif; ?>
                    </div>

                    <?php if (session()->get('usuario')['tipo'] ?? '' === 'super_admin'): ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tipo</label>
                                <select class="form-select rounded-3" name="tipo">
                                    <option value="usuario" <?= (($usuario['tipo'] ?? old('tipo') ?? 'usuario') === 'usuario') ? 'selected' : '' ?>>Usuário</option>
                                    <option value="admin" <?= (($usuario['tipo'] ?? old('tipo') ?? '') === 'admin') ? 'selected' : '' ?>>Administrador</option>
                                    <option value="super_admin" <?= (($usuario['tipo'] ?? old('tipo') ?? '') === 'super_admin') ? 'selected' : '' ?>>Super Admin</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <select class="form-select rounded-3" name="ativo">
                                    <option value="1" <?= ((int) ($usuario['ativo'] ?? old('ativo') ?? 1) === 1) ? 'selected' : '' ?>>Ativo</option>
                                    <option value="0" <?= ((int) ($usuario['ativo'] ?? old('ativo') ?? 1) === 0) ? 'selected' : '' ?>>Bloqueado</option>
                                </select>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary" type="submit">Salvar</button>
                        <a href="<?= site_url($usuario ? 'usuarios' : 'cardapio') ?>" class="btn btn-outline-secondary">Voltar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
