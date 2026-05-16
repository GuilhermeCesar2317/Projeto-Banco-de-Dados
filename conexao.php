<?php
// conexao.php

$host = 'sql306.infinityfree.com'; // Geralmente é localhost se estiver usando XAMPP/WAMP
$dbname = 'if0_41936764_geek_consultas'; // O nome do banco de dados que você criou
$user = 'if0_41936764'; // Seu usuário do MySQL (root é o padrão local)
$pass = '0E4ynKru3Tg'; // Sua senha do MySQL (deixe vazio se for o padrão do XAMPP)

try {
    // Cria a conexão usando PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    
    // Configura o PDO para lançar exceções em caso de erros
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    // Se der erro, para a execução e avisa qual foi o problema
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>