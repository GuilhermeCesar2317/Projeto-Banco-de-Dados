<?php
// dashboard.php
session_start();

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: login.php");
    exit();
}

require_once 'conexao.php';

// Busca os agendamentos relacionando as tabelas
$sql = "SELECT a.id, c.nome AS cliente_nome, c.email AS cliente_email, 
               s.nome AS servico_nome, a.mensagem, a.status, a.data_solicitacao 
        FROM agendamentos a
        JOIN clientes c ON a.cliente_id = c.id
        JOIN servicos s ON a.servico_id = s.id
        ORDER BY a.data_solicitacao DESC";

$stmt = $pdo->query($sql);
$agendamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Geek Consultas | Painel Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .panel-container { padding: 3rem 5%; margin-top: 40px; }
        .panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        table { width: 100%; border-collapse: collapse; background: #202024; margin-top: 1rem; border-radius: 8px; overflow: hidden; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #323238; }
        th { background-color: #121214; color: #00ff88; font-family: monospace; }
        
        /* Estilização do menu de status */
        .status-select {
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
            background-color: #121214;
            font-weight: bold;
            font-family: monospace;
            border: 1px solid #323238;
            cursor: pointer;
            outline: none;
        }
        /* Cores dinâmicas para ajudar o professor a visualizar o status */
        .status-pendente { color: #ffbb00; border-color: #ffbb00; }
        .status-andamento { color: #00bfff; border-color: #00bfff; }
        .status-concluido { color: #00ff88; border-color: #00ff88; }

        .btn-logout { color: #ff3333; border: 1px solid #ff3333; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px; font-family: monospace; }
        .btn-logout:hover { background: #ff3333; color: #fff; }
    </style>
</head>
<body>

    <div class="panel-container">
        <div class="panel-header">
            <h2>Painel de Controle do Admin</h2>
            <div>
                <span style="margin-right: 15px; color: #a8a8b3;">Logado como: <strong><?= $_SESSION['usuario_logado']; ?></strong></span>
                <a href="logout.php" class="btn-logout">Sair / Logout</a>
            </div>
        </div>

        <h3 style="color: #00ff88; font-family: monospace; margin-bottom: 1rem;">&gt; Gerenciar Solicitações:</h3>

        <?php if (count($agendamentos) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Cliente</th>
                        <th>E-mail</th>
                        <th>Serviço</th>
                        <th>Mensagem/Detalhes</th>
                        <th>Alterar Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($agendamentos as $row): ?>
                        <?php 
                            // Define uma classe CSS baseada no status atual para pintar o select
                            $classe_status = 'status-pendente';
                            if ($row['status'] == 'em_analise') $classe_status = 'status-andamento';
                            if ($row['status'] == 'concluido') $classe_status = 'status-concluido';
                        ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($row['data_solicitacao'])); ?></td>
                            <td><strong><?= htmlspecialchars($row['cliente_nome']); ?></strong></td>
                            <td><?= htmlspecialchars($row['cliente_email']); ?></td>
                            <td><span style="color: #00ff88;"><?= htmlspecialchars($row['servico_nome']); ?></span></td>
                            <td><?= htmlspecialchars($row['mensagem']); ?></td>
                            <td>
                                <form action="atualizar_status.php" method="POST" style="margin:0;">
                                    <input type="hidden" name="agendamento_id" value="<?= $row['id']; ?>">
                                    
                                    <select name="novo_status" onchange="this.form.submit()" class="status-select <?= $classe_status; ?>">
                                        <option value="pendente" <?= $row['status'] == 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                                        <option value="em_analise" <?= $row['status'] == 'em_analise' ? 'selected' : ''; ?>>Em Andamento</option>
                                        <option value="concluido" <?= $row['status'] == 'concluido' ? 'selected' : ''; ?>>Concluído</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #a8a8b3;">Nenhum agendamento encontrado no banco de dados até o momento.</p>
        <?php endif; ?>
        
        <p style="margin-top: 2rem;"><a href="index.html" style="color: #00ff88; text-decoration: none;">← Voltar para o Site Principal</a></p>
    </div>

</body>
</html>