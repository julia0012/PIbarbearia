<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/funcoesadm.php';

if (!isset($_SESSION['user']['id'])) {
    header("Location: ../index.php");
    exit;
}

$idBarbeiro = $_SESSION['user']['id'];

try {
    // Adicionado a.idAgendamento para podermos identificar qual registro atualizar
    $sql = "SELECT a.idAgendamento, a.dataAgendamento, c.nome AS cliente, s.nomeServico, a.status 
            FROM agendamento a
            JOIN cliente c ON a.idCliente = c.idCliente
            JOIN servico s ON a.idServico = s.idServico
            WHERE a.idADMbarbeiro = :id 
            AND UPPER(TRIM(a.status)) <> 'CANCELADO' 
            ORDER BY a.dataAgendamento ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $idBarbeiro, PDO::PARAM_INT);
    $stmt->execute();
    $lista = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro no banco: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agenda Admin - Imperial</title>
    <style>
        body { background-color: #0f0f0f; color: #fff; font-family: sans-serif; margin: 0; }
        .container { padding: 40px; max-width: 1100px; margin: auto; }
        h2 { color: #8B0000; text-transform: uppercase; letter-spacing: 2px; }
        table { width: 100%; border-collapse: collapse; background: #1a1a1a; border-radius: 8px; overflow: hidden; margin-top: 20px; }
        th { background: #252525; color: #8B0000; padding: 15px; text-align: left; font-size: 13px; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #333; }
        
        /* Estilização do Select de Status */
        .status-select {
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            color: #fff;
            outline: none;
            transition: 0.3s;
        }
        
        /* Cores baseadas no valor */
        .select-agendado { background: #d48309; color: #000; }
        .select-pendente { background: #555; color: #fff; }
        .select-confirmado { background: #1b5e20; color: #fff; }

    </style>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php
$basePath = '../';
include '../includes/header.php';
?>
<div class="container">
    <h2>Agenda Completa</h2>
    <table>
        <thead>
            <tr>
                <th>Data</th> 
                <th>Hora</th>
                <th>Cliente</th>
                <th>Serviço</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($lista)): ?>
                <?php foreach ($lista as $item): 
                    $statusLimpo = strtolower(trim($item['status']));
                    if ($statusLimpo === 'cancelado') continue; 
                    
                    // Define a classe CSS inicial
                    $classeCor = "select-" . $statusLimpo;
                ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($item['dataAgendamento'])) ?></td>
                        <td><strong><?= date('H:i', strtotime($item['dataAgendamento'])) ?></strong></td>
                        <td><?= htmlspecialchars($item['cliente']) ?></td>
                        <td><?= htmlspecialchars($item['nomeServico']) ?></td>
                        <td>
                            <select class="status-select <?= $classeCor ?>" 
                                    onchange="atualizarStatus(this, <?= $item['idAgendamento'] ?>)">
                                <option value="pendente" <?= $statusLimpo == 'pendente' ? 'selected' : '' ?>>PENDENTE</option>
                                <option value="agendado" <?= $statusLimpo == 'agendado' ? 'selected' : '' ?>>AGENDADO</option>
                                <option value="confirmado" <?= $statusLimpo == 'confirmado' ? 'selected' : '' ?>>CONFIRMADO</option>
                                <option value="cancelado">CANCELAR</option>
                            </select>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #888; padding: 50px;">Nenhum agendamento ativo encontrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function atualizarStatus(select, id) {
    const novoStatus = select.value;
    
    // Feedback visual de carregamento
    select.style.opacity = "0.5";

    fetch('atualizarstatus.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}&status=${novoStatus}`
    })
    .then(response => response.json())
    .then(data => {
        select.style.opacity = "1";
        if(data.success) {
            // Atualiza a cor do select dinamicamente
            select.className = 'status-select select-' + novoStatus;
            
            // Se cancelar, remove a linha da tabela
            if(novoStatus === 'cancelado') {
                select.closest('tr').remove();
            }
        } else {
            alert('Erro ao atualizar: ' + data.message);
        }
    })
    .catch(err => {
        select.style.opacity = "1";
        alert('Erro de conexão com o servidor.');
    });
}
</script>
   <?php
$basePath = '../';
include '../includes/footer.php';
?>
</body>
</html>