<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<h1>Editar Quantidade de Estoque</h1>

<?php if (session()->has('erros')): ?>
    <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 15px;">
        <strong>Erro:</strong> <?= session()->getFlashdata('erros') ?>
    </div>
<?php endif ?>

<form method='post' action='<?= site_url('estoque/atualizar-estoque') ?>'>
    <?= csrf_field() ?>
    
    <input type='hidden' name='id_produto' value='<?= esc($produto['id']) ?>'>
    
    <p><strong>Produto:</strong> <?= esc($produto['nome']) ?></p>
    
    <label for='quantidade'>Quantidade Atual:</label><br>
    <input type='number' id='quantidade' name='quantidade' 
        value='<?= esc($produto['estoque']) ?>' 
        min='0' required style='padding: 8px; width: 200px;'><br><br>
    
    <button type='submit' style='padding: 8px 16px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;'>
        Atualizar Estoque
    </button>
    
    <a href='<?= site_url('estoque') ?>' style='padding: 8px 16px; background-color: #6c757d; color: white; border: none; border-radius: 4px; text-decoration: none; display: inline-block; margin-left: 10px;'>
        Cancelar
    </a>
</form>

<?= $this->endSection() ?>
