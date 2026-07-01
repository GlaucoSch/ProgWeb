<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<?php /** @var array<string,mixed>|null $produto */ ?>

<h1>Editar Produto</h1>

<!-- Caso a controller for com return 
view e passando os erros como parâmetro -->
<?php // $errors = $erros ?? [] 
?>

<?php $errors = session()->getFlashdata('errors') ?? [] ?>

<?php if (!empty($errors)): ?>
    <ul style='color:red'>
        <?php foreach ($errors as $e): ?>
            <?php if (is_array($e)): ?>
                <?php foreach ($e as $message): ?>
                    <li><?= esc((string) $message); ?></li>
                <?php endforeach ?>
            <?php else: ?>
                <li><?= esc((string) $e); ?></li>
            <?php endif ?>
        <?php endforeach ?>
    </ul>
<?php endif ?>


<form method='post' action='<?= site_url('produtos/atualizar/' . ($produto['id'] ?? '')) ?>' enctype='multipart/form-data'>
    <?= csrf_field() ?>
    <label>Nome:</label><br>
    <input type='text' name='nome'
        value='<?= esc(old('nome', $produto['nome'] ?? '')); ?>' required><br><br>

    <label>Preco (R$):</label><br>
    <input type='number' name='preco' step='0.01'
        value='<?= esc(old('preco', $produto['preco'] ?? '')) ?>'
        required><br><br>

    <?php $categoriaAtual = old('categoria', $produto['categoria'] ?? 'Lanches'); ?>
    <label>Categoria:</label><br>
    <select name='categoria' required>
        <option value=''>Selecione uma categoria</option>
        <?php $categoriasDisponiveis = $categorias ?? []; if (!empty($categoriaAtual) && !in_array($categoriaAtual, $categoriasDisponiveis, true)) { $categoriasDisponiveis[] = $categoriaAtual; } ?>
        <?php foreach ($categoriasDisponiveis as $categoria): ?>
            <option value='<?= esc($categoria) ?>' <?= $categoriaAtual === $categoria ? 'selected' : '' ?>>
                <?= esc($categoria) ?>
            </option>
        <?php endforeach ?>
    </select><br><br>

    <!-- exibe a foto atual se existir -->
    <?php if (!empty($produto['foto'])): ?>
        <img src='<?= base_url('uploads/produtos/' . esc((string) ($produto['foto'] ?? ''))) ?>'
            style='width:80px; height:80px; object-fit:cover;'><br>
        <small>Deixe em branco para manter a foto atual</small><br><br>
    <?php endif ?>

    <label>Nova foto (opcional):</label><br>
    <input type='file' name='foto' accept='image/*'><br><br>


    <button type='submit'>Salvar Alteracoes</button>
    <a href='<?= site_url('produtos') ?>'>Cancelar</a>
</form>
<?= $this->endSection() ?>