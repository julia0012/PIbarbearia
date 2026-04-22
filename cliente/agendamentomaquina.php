<?php
session_start();
// Sobe um nível para achar a pasta 'includes' na raiz
require_once '../includes/config.php';

// Proteção: Garante que só clientes logados acessem
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'cliente') {
    header('Location: ../cadastro/login.php');
    exit;
}

// MUDANÇA: Captura o ID do serviço vindo da URL (ex: ?servico=1)
$servicoPreSelecionado = isset($_GET['servico']) ? $_GET['servico'] : '';

$error = '';

// Busca todos os serviços cadastrados no banco para o select
try {
    $stmtServicos = $pdo->query("SELECT * FROM servico");
    $servicos = $stmtServicos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao carregar serviços: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idCliente = $_SESSION['user']['id'];
    $idServico = $_POST['servico'];
    $dataHora  = $_POST['data_hora'];

    if (!empty($idServico) && !empty($dataHora)) {
        try {
            $sql = "INSERT INTO agendamento (idCliente, idServico, dataAgendamento, status) 
                    VALUES (:cliente, :servico, :data, 'pendente')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':cliente' => $idCliente,
                ':servico' => $idServico,
                ':data'    => $dataHora
            ]);

            // Após agendar com sucesso, volta para o perfil do cliente
            header("Location: perfil.php?agendamento=sucesso");
            exit;
        } catch (PDOException $e) {
            $error = "Erro ao gravar agendamento: " . $e->getMessage();
        }
    } else {
        $error = "Por favor, preencha todos os campos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agendamento - Imperial Barbershop</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .agend-container { max-width: 500px; margin: 50px auto; padding: 25px; background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select, input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-enviar { width: 100%; padding: 12px; background: #333; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; margin-top: 10px; font-weight: bold; }
        .btn-enviar:hover { background: #d4af37; color: #000; }
        .btn-voltar { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo"><img src="../img/Mídia.png" alt="Logo" style="width:100px;"></div>
        <nav class="navigation">
            <ul>
                <li><a href="../perfil.php">Meu Perfil</a></li>
                <li><a href="../index.php">Home</a></li>
            </ul>
        </nav>
    </header>

    <main class="agend-container">
        <h2 style="text-align: center; margin-bottom: 20px;">Finalize seu Agendamento</h2>
        
        <?php if ($error): ?>
            <p style="color: red; text-align: center; background: #fee; padding: 10px; border-radius: 4px;"><?= $error ?></p>
        <?php endif; ?>

        <form action="agendamento.php" method="POST">
            <div class="form-group">
                <label for="servico">Serviço Selecionado:</label>
                <select name="servico" id="servico" required>
                    <option value="">Selecione um serviço</option>
                    <?php foreach ($servicos as $s): ?>
                        <option value="<?= $s['idServico'] ?>" <?= ($servicoPreSelecionado == $s['idServico']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['nomeServico']) ?> - R$ <?= number_format($s['preco'], 2, ',', '.') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="data_hora">Escolha Data e Horário:</label>
                <input type="datetime-local" name="data_hora" id="data_hora" required>
            </div>

            <button type="submit" class="btn-enviar">Confirmar Horário</button>
            <a href="../maquina/maquina.php" class="btn-voltar">← Mudar tipo de corte</a>
        </form>
    </main>
       <?php
$basePath = '../';
include '../includes/footer.php';
?>
</body>
</html>