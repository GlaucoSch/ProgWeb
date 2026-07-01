
<?= $this->extend('templates/public') ?>

<?= $this->section('title') ?>Cadastro da Cantina<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
    <div class="bg-white rounded-4 shadow-sm p-4">
        <h1>Bem-vindo(a)!</h1>
        <p>Esta é a página de cadastro da cantina.</p>
        <a class="btn btn-primary" href="<?= site_url('admin-produtos') ?>">Administrar Produtos</a>
    </div>
<?= $this->endSection() ?>
   