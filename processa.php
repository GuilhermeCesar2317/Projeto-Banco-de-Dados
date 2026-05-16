<?php
// processa.php

// 1. Inclui o arquivo de conexão que você já criou
require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Captura e limpa os dados vindos do formulário
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $assunto_slug = $_POST['assunto']; // Virá 'desenvolvimento', 'infraestrutura' ou 'suporte'
    $mensagem = trim($_POST['mensagem']);

    try {
        // Inicia uma Transação no banco. 
        // Isso garante que se houver erro no meio do caminho, nada seja salvo pela metade.
        $pdo->beginTransaction();

        // -------------------------------------------------------------
        // PASSO 1: Verificar se o cliente já existe pelo E-mail
        // -------------------------------------------------------------
        $sql_cliente_check = "SELECT id FROM clientes WHERE email = :email";
        $stmt_check = $pdo->prepare($sql_cliente_check);
        $stmt_check->bindParam(':email', $email);
        $stmt_check->execute();
        $cliente = $stmt_check->fetch(PDO::FETCH_ASSOC);

        if ($cliente) {
            // Se o cliente já existe, pegamos o ID dele
            $cliente_id = $cliente['id'];
        } else {
            // Se não existe, cadastramos ele na tabela 'clientes'
            $sql_cliente_ins = "INSERT INTO clientes (nome, email) VALUES (:nome, :email)";
            $stmt_ins_cli = $pdo->prepare($sql_cliente_ins);
            $stmt_ins_cli->bindParam(':nome', $nome);
            $stmt_ins_cli->bindParam(':email', $email);
            $stmt_ins_cli->execute();
            
            // Pegamos o ID que o MySQL acabou de gerar para esse novo cliente
            $cliente_id = $pdo->lastInsertId();
        }

        // -------------------------------------------------------------
        // PASSO 2: Descobrir o ID do Serviço baseado na seleção do form
        // -------------------------------------------------------------
        // Como no banco cadastramos os serviços, vamos buscar pelo nome aproximado
        $busca_servico = "";
        if ($assunto_slug == 'desenvolvimento') $busca_servico = 'Desenvolvimento Web';
        if ($assunto_slug == 'infraestrutura') $busca_servico = 'Infraestrutura';
        if ($assunto_slug == 'suporte') $busca_servico = 'Suporte';

        $sql_servico = "SELECT id FROM servicos WHERE nome = :nome_servico";
        $stmt_ser = $pdo->prepare($sql_servico);
        $stmt_ser->bindParam(':nome_servico', $busca_servico);
        $stmt_ser->execute();
        $servico = $stmt_ser->fetch(PDO::FETCH_ASSOC);

        // Caso não ache o serviço por algum motivo, define um padrão ou lança erro
        if (!$servico) {
            throw new Exception("Serviço selecionado não encontrado no banco de dados.");
        }
        $servico_id = $servico['id'];

        // -------------------------------------------------------------
        // PASSO 3: Gravar o Agendamento na tabela principal
        // -------------------------------------------------------------
        $sql_agendamento = "INSERT INTO agendamentos (cliente_id, servico_id, mensagem) 
                            VALUES (:cliente_id, :servico_id, :mensagem)";
        
        $stmt_agenda = $pdo->prepare($sql_agendamento);
        $stmt_agenda->bindParam(':cliente_id', $cliente_id);
        $stmt_agenda->bindParam(':servico_id', $servico_id);
        $stmt_agenda->bindParam(':mensagem', $mensagem);
        $stmt_agenda->execute();

        // Se tudo deu certo até aqui, confirma as gravações no banco
        $pdo->commit();

        // Alerta de sucesso e redirecionamento
        echo "<script>
                alert('Obrigado, $nome! Seu agendamento na Geek Consultas foi salvo com sucesso de forma relacional.');
                window.location.href = 'index.html';
              </script>";

    } catch (Exception $e) {
        // Se algo deu errado, desfaz qualquer alteração feita no banco nesta tentativa
        $pdo->rollBack();
        echo "Erro ao processar o agendamento: " . $e->getMessage();
    }

} else {
    header("Location: index.html");
    exit();
}
?>