<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--<title><?= $this->renderSection('title') ?: 'Cantina' ?>teste</title>-->
    <title>Cantina da Escola</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- estilos personalizados para esta página -->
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
            <div class="d-flex align-items-center gap-3">
                <?php if (session()->get('logado')): ?>
                    <a class="nav-link d-inline text-white" href="<?= site_url('cardapio') ?>">Cardápio</a>
                    <a class="nav-link d-inline text-white" href="<?= site_url('consumo') ?>">Painel de Consumo</a>
                    <a class="nav-link d-inline text-white" href="<?= site_url('vendas') ?>">Painel de Vendas</a>
                    <a class="nav-link d-inline text-white" href="<?= site_url('relatorio-totem') ?>">Relatório de Totens</a>
                    <a class="nav-link d-inline text-white" href="<?= site_url('meu-perfil') ?>">Meu perfil</a>
                    <?php if (session()->get('usuario')['tipo'] ?? '' === 'super_admin'): ?>
                        <a class="nav-link d-inline text-white" href="<?= site_url('usuarios') ?>">Usuários</a>
                    <?php endif; ?>
                    <form action="<?= site_url('logout') ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="nav-link d-inline text-white border-0 bg-transparent p-0">Sair</button>
                    </form>
                <?php else: ?>
                    <a class="nav-link d-inline text-white" href="<?= site_url('login') ?>">Login</a>
                    <a class="nav-link d-inline text-white" href="<?= site_url('cadastrar') ?>">Cadastrar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="page-content">
        <?= $this->renderSection('conteudo') ?>
    </main>

    <footer class="page-footer">
        <p>© <?= date('Y') ?> Cantina</p>
    </footer><!-- import do JavaScript do Bootstrap para ativar componentes interativos -->
</body>
</html>
