<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?: 'Cantina' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f8f9fa;
        }
        .navbar-custom {
            background: #343a40;
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: #fff;
        }
        .page-content {
            max-width: 960px;
            margin: 3rem auto;
            padding: 0 1rem;
        }
        .page-footer {
            margin-top: 3rem;
            padding: 1rem 0;
            text-align: center;
            color: #6c757d;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= site_url('/') ?>">Cantina</a>
            <div>
                <a class="nav-link d-inline text-white" href="<?= site_url('login') ?>">Login</a>
                <a class="nav-link d-inline text-white" href="<?= site_url('cadastrar') ?>">Cadastrar</a>
            </div>
        </div>
    </nav>

    <main class="page-content">
        <?= $this->renderSection('conteudo') ?>
    </main>

    <footer class="page-footer">
        <p>© <?= date('Y') ?> Cantina</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
