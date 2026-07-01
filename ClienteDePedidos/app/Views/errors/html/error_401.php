<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>401 Não autorizado</title>
    <!-- estilos personalizados para esta página -->
<style>
        body {
            height: 100%;
            margin: 0;
            background: #f7f7f7;
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            max-width: 640px;
            margin: 2rem;
            padding: 2rem 2.5rem;
            background: #fff;
            border-radius: 0.75rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.07);
            text-align: center;
        }
        h1 {
            font-size: 4rem;
            margin: 0;
            color: #d84315;
        }
        h2 {
            font-size: 1.5rem;
            margin: 0.5rem 0 1rem;
            color: #444;
        }
        p {
            font-size: 1rem;
            line-height: 1.8;
            margin: 1rem 0 1.8rem;
            color: #555;
        }
        .alert {
            display: inline-block;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            border-radius: 0.5rem;
            text-align: left;
            max-width: 520px;
        }
        .actions {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .button,
        .link {
            display: inline-block;
            padding: 0.85rem 1.6rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 600;
        }
        .button {
            background: #4a90e2;
            color: white;
        }
        .link {
            color: #4a90e2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>401</h1>
        <h2>Não autorizado</h2>
        <div class="alert">
            <?= esc($message ?? 'Você não tem permissão para acessar esta página.') ?>
        </div>
        <p>Você não pode continuar neste recurso porque sua sessão atual não tem autorização.</p>
        <div class="actions">
            <a class="button" href="javascript:history.back()">Voltar</a>
            <a class="link" href="/">Ir para a página inicial</a>
        </div>
    </div>
</body>
</html>
