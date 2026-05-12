<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Feed</title>
</head>

<body>

    <?php if(session()->getFlashdata('success')): ?>
        <p style="color:green;">
            <?= session()->getFlashdata('success') ?>
        </p>
    <?php endif; ?>

    <h1>Feed da Rede Social</h1>

    <p>Usuário logado: <?= session()->get('nome') ?></p>

    <a href="/logout">Sair</a>

</body>
</html>