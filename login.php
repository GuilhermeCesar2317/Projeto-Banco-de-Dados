<?php
// login.php
session_start();
require_once 'conexao.php';

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $senha = trim($_POST['senha']);

    // Busca o usuário no banco
    $sql = "SELECT * FROM usuarios WHERE usuario = :usuario AND senha = :senha";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->bindParam(':senha', $senha);
    $stmt->execute();
    
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Se achou o usuário, salva na sessão e vai para o painel
        $_SESSION['usuario_logado'] = $user['usuario'];
        header("Location: dashboard.php");
        exit();
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Geek Consultas | Login Admin</title>
    <link rel="stylesheet" href="style.css"> <style>
        .login-container { max-width: 400px; margin: 100px auto; padding: 2rem; background: #202024; border-radius: 8px; border-top: 4px solid #00ff88; }
        .error-msg { color: #ff3333; font-family: monospace; margin-bottom: 1rem; text-align: center; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2 style="text-align: center; margin-bottom: 1.5rem; font-family: monospace; color: #00ff88;">&lt;Admin_Login/&gt;</h2>
        
        <?php if(!empty($erro)): ?>
            <div class="error-msg"><?= $erro; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="input-group">
                <label>Usuário:</label>
                <input type="text" name="usuario" required placeholder="Digite o usuário">
            </div>
            <div class="input-group">
                <label>Senha:</label>
                <input type="password" name="senha" required placeholder="Digite a senha">
            </div>
            <button type="submit" class="btn-submit">Entrar no Sistema</button>
        </form>
    </div>
</body>
</html>