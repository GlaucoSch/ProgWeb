<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?: 'Autenticação' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- estilos personalizados para esta página -->
<style>
        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #f2f4f8;
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
        }
        .auth-card {
            width: min(480px, calc(100% - 2rem));
            padding: 2rem;
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        }
        .auth-card h1 {
            font-size: 1.75rem;
            margin-bottom: 1rem;
        }
        .auth-card .form-control,
        .auth-card .btn {
            border-radius: 0.75rem;
        }
        .auth-card .small-link {
            display: inline-block;
            margin-top: 1rem;
            color: #4a90e2;
            text-decoration: none;
        }
        .alert {
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <?= $this->renderSection('conteudo') ?>
    </div><!-- import do JavaScript do Bootstrap para ativar componentes interativos -->

</body>
</html>
