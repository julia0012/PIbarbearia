<?php
session_start();
require_once '../includes/config.php';

// 1. Proteção de Acesso
$user = $_SESSION['user'] ?? null;
if (!$user || ($user['role'] ?? '') !== 'cliente') {
    header('Location: ../cadastro/login.php');
    exit;
}

$servicoPreSelecionado = $_GET['servico'] ?? '';
$error = '';

// 2. Busca os serviços
try {
    $stmtServicos = $pdo->query("SELECT * FROM servico");
    $servicos = $stmtServicos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao carregar serviços: " . $e->getMessage());
}

// 3. Processamento do Formulário
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idCliente = $user['id'];
    $idServico = $_POST['servico'] ?? '';
    // SINCRONIZADO: O nome aqui deve ser 'data_hora' para bater com o input hidden abaixo
    $dataInicioPretendida = $_POST['data_hora'] ?? ''; 

    if (!empty($idServico) && !empty($dataInicioPretendida)) {
        try {
            $stmtDur = $pdo->prepare("SELECT duracao FROM servico WHERE idServico = :id");
            $stmtDur->execute([':id' => $idServico]);
            $servicoAtual = $stmtDur->fetch(PDO::FETCH_ASSOC);
            $duracaoMinutos = $servicoAtual['duracao'];

            $dataFimPretendida = date('Y-m-d H:i:s', strtotime("+$duracaoMinutos minutes", strtotime($dataInicioPretendida)));

            // TRAVA DE SOBREPOSIÇÃO
            $sqlCheck = "SELECT a.idAgendamento FROM agendamento a 
                         JOIN servico s ON a.idServico = s.idServico
                         WHERE UPPER(TRIM(a.status)) <> 'CANCELADO'
                         AND (:inicio < DATE_ADD(a.dataAgendamento, INTERVAL s.duracao MINUTE) 
                         AND :fim > a.dataAgendamento)";
            
            $stmtCheck = $pdo->prepare($sqlCheck);
            $stmtCheck->execute([':inicio' => $dataInicioPretendida, ':fim' => $dataFimPretendida]);

            if ($stmtCheck->rowCount() > 0) {
                $error = "❌ Horário indisponível! Alguém acabou de reservar este horário.";
            } else {
                $sql = "INSERT INTO agendamento (idCliente, idServico, dataAgendamento, status) 
                        VALUES (:cliente, :servico, :data, 'pendente')";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':cliente' => $idCliente,
                    ':servico' => $idServico,
                    ':data'    => $dataInicioPretendida
                ]);

                header("Location: perfil.php?agendamento=sucesso");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Erro no banco: " . $e->getMessage();
        }
    } else {
        $error = "Por favor, selecione a data e o horário!";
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
        body { background: #000; color: #fff; }
        .agend-container { max-width: 500px; margin: 50px auto; padding: 25px; background: #fff; border-radius: 8px; color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select, input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-enviar { width: 100%; padding: 12px; background: #8B0000; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; }
        .btn-enviar:hover { background: #600000; }
        .btn-voltar { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #666; }
    </style>
</head>
<body>
    <header style="padding: 20px; text-align: center; border-bottom: 2px solid #8B0000;">
        <img src="../img/Mídia.png" alt="Logo" style="height: 80px;">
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
                    <?php foreach ($servicos as $s): ?>
                        <option value="<?= $s['idServico'] ?>" <?= ($servicoPreSelecionado == $s['idServico']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['nomeServico']) ?> - R$ <?= number_format($s['preco'], 2, ',', '.') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="datasomente">Escolha a Data:</label>
                <input type="date" id="datasomente" min="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label for="horaselecionada">Horários Disponíveis:</label>
                <select id="horaselecionada" required disabled>
                    <option value="">Selecione a data primeiro...</option>
                </select>
                <input type="hidden" name="data_hora" id="datahorafinal">
            </div>

            <button type="submit" class="btn-enviar">Confirmar Agendamento</button>
            <a href="../index.php" class="btn-voltar">← Voltar</a>
        </form>
    </main>

<script>
    const inputData = document.getElementById('datasomente');
    const selectHora = document.getElementById('horaselecionada');
    const inputFinal = document.getElementById('datahorafinal');

    inputData.addEventListener('change', function() {
        const data = this.value;
        if (!data) return;

        selectHora.innerHTML = '<option>Buscando horários...</option>';
        selectHora.disabled = true;

        // Verifique se o caminho do arquivo está correto (se o agendamento.php está na mesma pasta que gethorario.php)
        fetch(`gethorario.php?data=${data}`)
            .then(response => {
                if (!response.ok) throw new Error('Erro na requisição');
                return response.json();
            })
            .then(horarios => {
                selectHora.innerHTML = '';

                if (horarios.length === 0) {
                    selectHora.innerHTML = '<option value="">Lotado para este dia</option>';
                    return;
                }

                selectHora.innerHTML = '<option value="">Selecione um horário</option>';

                horarios.forEach(hora => {
                    const option = document.createElement('option');
                    option.value = hora;
                    option.textContent = hora;
                    selectHora.appendChild(option);
                });

                selectHora.disabled = false;
            })
            .catch(error => {
                console.error("Erro no Fetch:", error);
                selectHora.innerHTML = '<option value="">Erro ao carregar horários</option>';
            });
    });

    selectHora.addEventListener('change', function() {
        if (this.value && inputData.value) {
            // Formata para o MySQL: YYYY-MM-DD HH:MM:00
            inputFinal.value = inputData.value + ' ' + this.value + ':00';
        }
    });
</script>
   <?php
$basePath = '../';
include '../includes/footer.php';
?>
</body>
</html>