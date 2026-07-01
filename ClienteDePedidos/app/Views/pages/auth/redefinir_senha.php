<!-- Esta página estende um template e define o conteúdo a ser exibido. -->
<?= $this->extend('templates/auth') ?>

<?= $this->section('title') ?>Redefinir Senha<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
    <h1 class="mb-4">Redefinir Senha</h1>

    <?php if (session()->getFlashData('sucesso')): ?>
        <div class="alert alert-success"><?= esc((string)session()->getFlashData('sucesso')) ?></div>
    <?php endif ?>

    <?php if (session()->getFlashData('erros')): ?>
        <div class="alert alert-danger"><?= esc((string)session()->getFlashData('erros')) ?></div>
    <?php endif ?>

    <?php if (isset($erro)): ?>
        <div class="alert alert-danger"><?= esc($erro) ?></div>
        <a class="btn btn-primary" href="<?= site_url('login') ?>">Voltar para login</a>
    <?php else: ?>
        <!-- formulário HTML usado para enviar dados ao servidor -->
" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= esc((string)($token ?? '')) ?>">

            <div class="mb-3">
                <label class="form-label">Nova Senha</label>
                <input type="password" class="form-control" name="senha" placeholder="Informe a nova senha" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirmar Senha</label>
                <input type="password" class="form-control" name="confirmar_senha" placeholder="Confirme a nova senha" required>
            </div>

            <button class="btn btn-primary w-100" type="submit">Redefinir Senha</button>
        </form>

        <div class="mt-3">
            <a class="small-link" href="<?= site_url('login') ?>">Voltar para login</a>
        </div>
    <?php endif ?>
<?= $this->endSection() ?>
