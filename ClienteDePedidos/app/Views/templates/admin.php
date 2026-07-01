<!-- define o tipo de documento HTML e o idioma da página -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- título da página que aparece na aba do navegador -->
    <title>Cardápio</title>

    <!-- link para o CSS do Bootstrap; fornece estilos prontos para a página -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- estilos personalizados para o layout desta página -->
    <style>
        /* define a cor de fundo da página inteira */
        body {
            background-color: #f8f9fa;
        }

        /* sidebar-desktop define a área vertical do menu lateral */
        .sidebar-desktop {
            min-height: 100vh;
            border-right: 1px solid #dee2e6;
        }

        /* menu-link estiliza cada item do menu como um bloco clicável */
        .menu-link {
            display: block;
            padding: 10px 12px;
            text-decoration: none;
            color: #212529;
            border-radius: 8px;
            margin-bottom: 6px;
        }

        /* estilo quando o mouse passa por cima do link do menu */
        .menu-link:hover {
            background-color: #e9ecef;
        }

        /* marcador visual para o item de menu ativo */
        .menu-link.ativo {
            background-color: #dee2e6;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <!-- navbar: barra de navegação no topo da página -->
    <nav class="navbar navbar-dark bg-dark px-3">
        <div class="d-flex align-items-center">
            <!-- botão mobile: aparece apenas em telas pequenas -->
            <button class="btn btn-outline-light d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuMobile" aria-controls="menuMobile">
                ☰
            </button>

            <!-- link para a página inicial -->
            <a class="navbar-brand mb-0" href="<?= site_url('/') ?>">
                Minha Logo
            </a>
        </div>

        <div class="d-flex align-items-center gap-3">
            <!-- mostra o e-mail do usuário se ele estiver logado -->
            <span class="text-white">
                <?= session()->get('logado') ? session()->get('usuario')['email'] : ''; ?>
            </span>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            
            <!-- menu lateral (sidebar) visível em telas maiores -->
            <aside class="col-md-3 col-lg-2 bg-white sidebar-desktop p-3 d-none d-md-block">
                <h6 class="text-muted mb-3">Menu</h6>

                <!-- link para a página de cardápio -->
                <a href="<?= site_url('cardapio') ?>" class="menu-link ativo">Cardápio</a>

                <!-- somente super_admin vê o link de usuários -->
                <?php if (session()->get('usuario')['tipo'] ?? '' === 'super_admin'): ?>
                    <a href="<?= site_url('usuarios') ?>" class="menu-link">Usuários</a>
                <?php endif; ?>

                <!-- mostra o botão de logout se o usuário estiver logado -->
                <?php if(session()->get('logado')): ?>
                    <a href="<?= site_url('logout') ?>" class="menu-link">Sair</a>
                <?php endif; ?>
            </aside>

            
            <!-- conteúdo das views aqui -->
            <main class="col-12 col-md-9 col-lg-10 px-3 px-md-4 py-4">
                <?= $this->renderSection('conteudo') ?>
            </main>

        </div>
    </div>

  
    <div class="offcanvas offcanvas-start" tabindex="-1" id="menuMobile" aria-labelledby="menuMobileLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="menuMobileLabel">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
        </div>

        <div class="offcanvas-body">
            <!-- links que aparecem no menu mobile -->
            <a href="<?= site_url('cardapio') ?>" class="menu-link ativo">Cardápio</a>

            <?php if(session()->get('logado')): ?>
                <a href="<?= site_url('logout') ?>" class="menu-link">Sair</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- import do JavaScript do Bootstrap para ativar componentes interativos -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>