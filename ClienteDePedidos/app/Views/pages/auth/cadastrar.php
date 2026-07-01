<?= $this->extend('templates/auth') ?>

<?= $this->section('title') ?>Cadastro<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
    <h1 class="mb-4">Cadastro</h1>

    <?php if (session()->getFlashData('erros')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashData('erros')) ?></div>
    <?php endif ?>

    <!-- formulário HTML usado para enviar dados ao servidor -->
     
    <form action="<?= site_url('cadastrar') ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input class="form-control" name="nome" placeholder="Informe o nome" value="<?= esc(old('nome')) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input class="form-control" name="email" placeholder="Informe o e-mail" value="<?= esc(old('email')) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Senha</label>
            <input type="password" class="form-control" name="senha" required>
        </div>

        <button class="btn btn-primary w-100" type="submit">Cadastrar</button>
    </form>

    <a class="small-link" href="<?= site_url('login') ?>">Já tem conta? Faça login</a>
<?= $this->endSection() ?>
