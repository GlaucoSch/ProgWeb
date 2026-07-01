<!-- Esta página estende um template e define o conteúdo a ser exibido. -->

<?= $this->extend('templates/public') ?>

<?= $this->section('title') ?>Página inicial<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
    <div class="bg-white rounded-4 shadow-sm p-4">
        <h1>Bem-vindo(a)!</h1>
        <p>Esta é a página inicial da cantina.</p>
        <a class="btn btn-primary" href="<?= site_url('/admin/cardapio') ?>">Admin cardápio</a>
    </div>
<?= $this->endSection() ?>
   