<!-- Esta página estende um template e define o conteúdo a ser exibido. -->
<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <h1 class="h3 mb-1">Meu perfil</h1>
                <p class="text-muted mb-4">Atualize seus dados e mantenha sua conta segura.</p>

                <?php if (session()->getFlashdata('sucesso')): ?>
                    <div class="alert alert-success rounded-3"><?= esc(session()->getFlashdata('sucesso')) ?></div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('erros')): ?>
                    <div class="alert alert-danger rounded-3"><?= esc(session()->getFlashdata('erros')) ?></div>
                <?php endif; ?>

                <!-- formulário HTML usado para enviar dados ao servidor -->
                <form action="<?= site_url('usuarios/perfil') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nome</label>
                        <input class="form-control rounded-3" name="nome" value="<?= esc($usuario['nome'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">E-mail</label>
                        <input class="form-control rounded-3" name="email" value="<?= esc($usuario['email'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nova senha</label>
                        <input type="password" class="form-control rounded-3" name="senha">
                        <small class="text-muted">Deixe em branco para manter a senha atual.</small>
                    </div>

                    <button class="btn btn-primary" type="submit">Salvar</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
