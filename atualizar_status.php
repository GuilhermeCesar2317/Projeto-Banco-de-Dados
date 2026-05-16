<?php
// atualizar_status.php (Versão Oficial e Funcional)
session_start();

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: login.php");
    exit();
}

require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agendamento_id'])) {
    $id = $_POST['agendamento_id'];
    $novo_status = $_POST['novo_status'];

    try {
        $sql = "UPDATE agendamentos SET status = :status WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':status', $novo_status);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    } catch (PDOException $e) {
        // Erros silenciosos para não quebrar a tela do admin
    }
}

// Retorna automaticamente para o painel
header("Location: dashboard.php");
exit();
?>