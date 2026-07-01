<!-- Esta página estende um template e define o conteúdo a ser exibido. -->
<?= $this->extend('templates/public') ?>

<?= $this->section('title') ?>Início<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
<div class="d-flex align-items-center justify-content-center min-vh-75">
    <div class="text-center p-5 rounded-4 shadow-sm bg-white" style="max-width: 520px;">
        <img src="<?= base_url('public/assets/logo.png') ?>" alt="Logo" style="max-width: 180px;" class="mb-4 d-none" id="logoPreview">
        <h1 class="fw-bold mb-3">Cantina da Escola</h1>
        <p class="text-muted mb-4">Escolha seus produtos e monte seu pedido em poucos passos.</p>
        <a href="<?= session()->get('logado') ? site_url('cardapio') : site_url('login') ?>" class="btn btn-primary btn-lg px-4">Iniciar</a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const img = document.getElementById('logoPreview');
        if (img) {
            img.classList.remove('d-none');
        }
    });
</script>
<?= $this->endSection() ?>
