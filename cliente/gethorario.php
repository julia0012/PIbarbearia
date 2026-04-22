<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

try {
    require_once '../includes/config.php'; 

    $data = $_GET['data'] ?? null;

    // Corrige formato BR → SQL
    if ($data && strpos($data, '/') !== false) {
        $partes = explode('/', $data);
        $data = $partes[2] . '-' . $partes[1] . '-' . $partes[0];
    }

    if (!$data) {
        echo json_encode([]);
        exit;
    }

    $inicio    = "09:00";
    $fim       = "23:00"; 
    $intervalo = 30;

    $stmt = $pdo->prepare("SELECT a.dataAgendamento, s.duracao 
                           FROM agendamento a 
                           JOIN servico s ON a.idServico = s.idServico 
                           WHERE DATE(a.dataAgendamento) = :data 
                           AND UPPER(TRIM(a.status)) <> 'CANCELADO'");
    $stmt->execute([':data' => $data]);

    $agendados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $horariosDisponiveis = [];
    $atual  = strtotime("$data $inicio");
    $limite = strtotime("$data $fim");

    while ($atual <= $limite) {
        $livre = true;

        foreach ($agendados as $ag) {
            $inicioOcupado = strtotime($ag['dataAgendamento']);
            $fimOcupado = strtotime("+" . $ag['duracao'] . " minutes", $inicioOcupado);

            if ($atual >= $inicioOcupado && $atual < $fimOcupado) {
                $livre = false;
                break;
            }
        }

        if ($livre) {
            if ($data == date('Y-m-d')) {
                if ($atual > time()) {
                    $horariosDisponiveis[] = date('H:i', $atual);
                }
            } else {
                $horariosDisponiveis[] = date('H:i', $atual);
            }
        }

        $atual = strtotime("+$intervalo minutes", $atual);
    }

    echo json_encode($horariosDisponiveis);

} catch (Exception $e) {
    echo json_encode([]);
}