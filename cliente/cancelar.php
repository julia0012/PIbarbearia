<?php
session_start();
require_once '../includes/config.php'; 

// Proteção: Garante que o usuário está logado
if (!isset($_SESSION['user']['id'])) {
    header("Location: ../index.php");
    exit;
}

$idAgendamento = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$idCliente = $_SESSION['user']['id'];

if ($idAgendamento > 0) {
    try {
        // SEGURANÇA EXTRA: Só cancela se o agendamento pertencer ao cliente logado
        // Isso evita que um usuário troque o ID na URL e cancele o horário de outra pessoa
        $sql = "UPDATE agendamento 
                SET status = 'CANCELADO' 
                WHERE idAgendamento = :idAgend 
                AND idCliente = :idCli";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':idAgend', $idAgendamento, PDO::PARAM_INT);
        $stmt->bindParam(':idCli', $idCliente, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            // Sucesso! Volta para o perfil
            header("Location: perfil.php?msg=sucesso");
            exit;
        }
    } catch (PDOException $e) {
        die("Erro ao cancelar no banco de dados: " . $e->getMessage());
    }
} else {
    header("Location: perfil.php"); 
    exit;
}
?>