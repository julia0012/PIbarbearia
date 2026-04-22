<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/funcoesadm.php';

$idBarbeiro = $_SESSION['user']['id'] ?? $_SESSION['user_id'] ?? null;
$idBarbeiro = 1;
// 2. Verificação de segurança
if (!$idBarbeiro || (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] !== 'admin')) {
    header("Location: ../admbarbeiro/perfiladm.php"); // Redireciona para o login se não estiver logado
    exit;
}

try {
    // 3. Busca agendamentos (usando nomes de tabelas em minúsculo conforme seu banco)
    $sql = "SELECT a.dataAgendamento, c.nome AS cliente, s.nomeServico, a.status 
            FROM agendamento a
            JOIN cliente c ON a.idCliente = c.idCliente
            JOIN servico s ON a.idServico = s.idServico
            WHERE a.idADMbarbeiro = :id 
            ORDER BY a.dataAgendamento ASC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $idBarbeiro, PDO::PARAM_INT);
    $stmt->execute();
    $lista = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro no banco: " . $e->getMessage());
}
?>