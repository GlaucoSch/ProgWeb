<?= $this->extend('templates/auth') ?>

<?= $this->section('title') ?>Login<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
    <h1 class="mb-4">Login</h1>

    <?php if (session()->getFlashData('sucesso')): ?>
        <div class="alert alert-success"><?= esc((string)session()->getFlashData('sucesso')) ?></div>
    <?php endif ?>

    <?php if (session()->getFlashData('erros')): ?>
        <div class="alert alert-danger"><?= esc((string)session()->getFlashData('erros')) ?></div>
    <?php endif ?>

    <form action="<?= site_url('login') ?>" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="redirect" value="<?= esc($redirect ?? 'produtos') ?>">

        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input class="form-control" name="email" placeholder="Informe o e-mail" value="<?= esc(old('email')) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Senha</label>
            <input type="password" class="form-control" name="senha" required>
        </div>

        <button class="btn btn-primary w-100" type="submit">Entrar</button>
    </form>

    <div class="mt-3">
        <a class="small-link" href="<?= site_url('recuperar-senha') ?>">Esqueceu a senha?</a>
        <br>
        <a class="small-link" href="<?= site_url('cadastrar') ?>">Ainda não tem conta? Cadastre-se</a>
    </div>
<?= $this->endSection() ?>
