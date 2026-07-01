<!-- Esta página estende um template e define o conteúdo a ser exibido. -->
<?= $this->extend('templates/auth') ?>

<?= $this->section('title') ?>Recuperar Senha<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
    <h1 class="mb-4">Recuperar Senha</h1>

    <p class="mb-4 text-muted">Informe o seu e-mail para receber um link de recuperação de senha.</p>

    <?php if (session()->getFlashData('sucesso')): ?>
        <div class="alert alert-success"><?= esc((string)session()->getFlashData('sucesso')) ?></div>
    <?php endif ?>

    <?php if (session()->getFlashData('erros')): ?>
        <div class="alert alert-danger"><?= esc((string)session()->getFlashData('erros')) ?></div>
    <?php endif ?>

    <!-- formulário HTML usado para enviar dados ao servidor -->
" method="POST">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input class="form-control" name="email" placeholder="Informe seu e-mail" value="<?= esc(old('email')) ?>" required>
        </div>

        <button class="btn btn-primary w-100" type="submit">Enviar Link de Recuperação</button>
    </form>

    <div class="mt-3">
        <a class="small-link" href="<?= site_url('login') ?>">Voltar para login</a>
    </div>
<?= $this->endSection() ?>
