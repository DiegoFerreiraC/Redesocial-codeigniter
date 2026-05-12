<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>

<body>

    <h1>Login</h1>

    <?php if(session()->getFlashdata('error')): ?>
        <p style="color:red;">
            <?= session()->getFlashdata('error') ?>
        </p>
    <?php endif; ?>

    <?php if(session()->getFlashdata('success')): ?>
        <p style="color:green;">
            <?= session()->getFlashdata('success') ?>
        </p>
    <?php endif; ?>

    <form action="/login" method="post">

        <input type="email" name="email" placeholder="E-mail" required>
        <br><br>

        <input type="password" name="senha" placeholder="Senha" required>
        <br><br>

        <button type="submit">Entrar</button>

    </form>

    <br>

    <a href="/register">Criar conta</a>

</body>
</html>