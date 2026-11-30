<?php
session_start();
require_once 'conexao.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = conectar();

    $sql = $pdo->prepare('SELECT * FROM funcionario WHERE login = ? AND senha = ?');
    $sql->execute([$_POST['login'], $_POST['senha']]);
    $funcionario = $sql->fetch();

    if ($funcionario) {
        $_SESSION['id_funcionario'] = $funcionario['id_funcionario']; 
        header('Location: listar.php');
        exit;
    } else {
        $erro = 'Login ou senha inválidos.';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Entrar · Academia Cooperberg</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Mesmo topo das outras páginas (com o banner), mas sem o menu -->
    <header class="topo">
        <span class="topo__titulo">ACADEMIA COOPERBERG</span>
    </header>

    <main class="conteudo conteudo--login">
        <section class="cartao cartao--login">
            <h1 class="cartao__titulo">Entrar</h1>
            <p class="cartao__subtitulo">Acesso restrito aos funcionários.</p>

            <!-- Se $erro estiver vazio, o CSS esconde esta caixa sozinho -->
            <p class="mensagem mensagem--erro" role="alert"><?= $erro ?></p>

            <form method="post" class="formulario">
                <label for="login">Login</label>
                <input class="campo" type="text" id="login" name="login" autocomplete="username" required autofocus>

                <label for="senha">Senha</label>
                <input class="campo" type="password" id="senha" name="senha" autocomplete="current-password" required>

                <button type="submit" class="botao botao--verde">Entrar</button>
            </form>
        </section>
    </main>

<?php include __DIR__ . '/partes/rodape.php'; ?>
</body>
</html>