<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Molang</title>
    <link rel="stylesheet" href="../css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;800;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="overlay"></div>

    <header>
        <img src="../img/molang.png" alt="Molang" class="logo">
    </header>

    <main class="login-wrapper">
        <section class="login-card">
            <h1>Entrar</h1>
            <form action="" method="POST" class="login-form">
                <div class="input-group">
                    <label for="usuario">Usuário</label>
                    <input type="text" name="usuario" id="usuario" placeholder="Digite seu usuário" required>
                </div>

                <div class="input-group">
                    <label for="senha">Senha</label>
                    <input type="password" name="senha" id="senha" placeholder="Digite sua senha" required>
                </div>

                <button type="submit" class="login-btn">Entrar</button>
            </form>

            <a href="index.php" class="back-link">Voltar</a>
        </section>
    </main>
</body>
</html>

<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST["usuario"] ?? "");
    $senha = trim($_POST["senha"] ?? "");

    $usuarioCorreto = "admin";
    $senhaCorreta = "1234";

    if ($usuario === $usuarioCorreto && $senha === $senhaCorreta) {
        $_SESSION["usuario"] = $usuario;
        header("Location: index.php");
        exit;
    }
}
?>