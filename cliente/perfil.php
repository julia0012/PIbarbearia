<?php
session_start();
require_once '../includes/config.php';

// Proteção da página
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'cliente') {
    header('Location: ../cadastro/login.php');
    exit;
}

$idCliente = $_SESSION['user']['id'];

try {
    // 1. Busca os dados do usuário
    $stmt = $pdo->prepare("SELECT * FROM cliente WHERE idCliente = :id");
    $stmt->execute([':id' => $idCliente]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Busca agendamentos filtrando os CANCELADOS (Reforçado com TRIM e UPPER)
    $sqlAgend = "SELECT a.*, s.nomeServico 
                 FROM agendamento a 
                 JOIN servico s ON a.idServico = s.idServico 
                 WHERE a.idCliente = :id 
                 AND UPPER(TRIM(a.status)) <> 'CANCELADO' 
                 ORDER BY a.dataAgendamento DESC";
    
    $stmtAgend = $pdo->prepare($sqlAgend);
    $stmtAgend->execute([':id' => $idCliente]);
    $agendamentos = $stmtAgend->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro no banco: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Perfil - Imperial Barbershop</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .perfil-container { max-width: 900px; margin: 60px auto; padding: 40px; background: #fff; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); color: #333; }
        .info-box { margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; border: 1px solid #ddd; text-align: left; }
        th { background: #333; color: white; }
        .status-agendado { color: green; font-weight: bold; }
        .status-pendente { color: orange; font-weight: bold; }
        /* Garante que a classe cancelado esconda o elemento caso ele chegue ao HTML */
        .status-cancelado { display: none !important; } 
        .btn-cancelar { color: #d9534f; text-decoration: none; font-weight: bold; border: 1px solid #d9534f; padding: 5px 10px; border-radius: 4px; }
        .btn-cancelar:hover { background: #d9534f; color: white; }
    </style>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
        <?php
$basePath = '../';
include '../includes/header.php';
?>
    <main class="perfil-container">
        <h1>Bem-vindo, <?= htmlspecialchars($usuario['nome'] ?? 'Cliente') ?>!</h1>
        
        <div class="info-box">
            <h3>Meus Dados</h3>
            <p><strong>E-mail:</strong> <?= htmlspecialchars($usuario['email'] ?? '') ?></p>
            <p><strong>Telefone:</strong> <?= htmlspecialchars($usuario['telefone'] ?? '') ?></p>
            <p><strong>Data de Nascimento:</strong> <?= isset($usuario['dataNasc']) ? date('d/m/Y', strtotime($usuario['dataNasc'])) : '' ?></p>
        </div>

        <div class="acoes">
            <a href="agendamento.php" class="btn-agendar" style="display:inline-block; padding:10px 20px; background:#333; color:#fff; text-decoration:none; border-radius:5px;">Novo Agendamento</a>
        </div>

        <br>
        <h3>Meus Agendamentos</h3>
        <?php if (count($agendamentos) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Serviço</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($agendamentos as $agend): 
                        $statusLimpo = strtolower(trim($agend['status'] ?: 'agendado'));
                        
                        // Trava extra no PHP: se for cancelado, pula para o próximo registro
                        if ($statusLimpo === 'cancelado') continue;

                        $classeStatus = 'status-' . $statusLimpo;
                    ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($agend['dataAgendamento'])) ?></td>
                            <td><?= htmlspecialchars($agend['nomeServico']) ?></td>
                            <td class="<?= $classeStatus ?>"><?= ucfirst($statusLimpo) ?></td>
                            <td>
                                <?php if ($statusLimpo == 'agendado' || $statusLimpo == 'pendente'): ?>
                                    <a href="cancelar.php?id=<?= $agend['idAgendamento'] ?>" class="btn-cancelar" onclick="return confirm('Tem certeza que deseja cancelar este agendamento?');">Cancelar</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Você não tem agendamentos ativos.</p>
        <?php endif; ?>
    </main>
       <?php
$basePath = '../';
include '../includes/footer.php';
?>
</body>
</html>