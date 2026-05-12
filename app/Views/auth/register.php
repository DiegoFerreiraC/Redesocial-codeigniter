<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
</head>

<body>

    <h1>Cadastro</h1>

    <?php if(session()->getFlashdata('error')): ?>
        <p style="color:red;">
            <?= session()->getFlashdata('error') ?>
        </p>
    <?php endif; ?>

    <form action="/register" method="post">

        <input type="text" name="nome" placeholder="Nome" required>
        <br><br>

        <input type="email" name="email" placeholder="E-mail" required>
        <br><br>

        <input type="password" name="senha" placeholder="Senha" required>
        <br><br>

        <input type="password" name="confirmar_senha" placeholder="Confirmar senha" required>
        <br><br>

        <button type="submit">Cadastrar</button>

    </form>

    <br>

    <a href="/login">Já tenho conta</a>

</body>
</html>