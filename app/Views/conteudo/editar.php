
<?= $this->extend('layout/main') ?>

<?= $this->section('conteudo') ?>

<h1>Editar conteúdo</h1>

<?php if (! empty($erros)): ?>
    <div class="erros">
        <?php foreach ($erros as $erro): ?>
            <p><?= esc($erro) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post"
      action="<?= site_url('conteudos/atualizar/' . $conteudo['Id']) ?>">

    <?= csrf_field() ?>

    <div>
        <label for="Titulo">Título</label>

        <input
            type="text"
            id="Titulo"
            name="Titulo"
            value="<?= esc($conteudo['Titulo'], 'attr') ?>"
            maxlength="255"
            required
        >
    </div>

    <div>
        <label for="Texto">Texto</label>

        <textarea
            id="Texto"
            name="Texto"
            rows="10"
            required
        ><?= esc($conteudo['Texto']) ?></textarea>
    </div>

    <button type="submit">
        Salvar alterações
    </button>

    <a href="<?= site_url('conteudos') ?>">
        Cancelar
    </a>

</form>

<?= $this->endSection() ?>
