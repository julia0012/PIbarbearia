<?php
// Caminho correto: sobe um nível para achar a pasta includes
require_once '../includes/config.php'; 
session_start();

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome     = trim($_POST["nome"]);
    $email    = trim($_POST["email"]);
    $senha    = $_POST["senha"];
    $telefone = trim($_POST["telefone"]);
    $dataNasc = $_POST["dataNasc"];

    if (empty($nome) || empty($email) || empty($senha) || empty($dataNasc)) {
        $error = 'Por favor, preencha todos os campos obrigatórios.';
    } else {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO cliente (nome, telefone, email, senha, dataNasc) 
                    VALUES (:nome, :telefone, :email, :senha, :dataNasc)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome'     => $nome,
                ':telefone' => $telefone,
                ':email'    => $email,
                ':senha'    => $senhaHash,
                ':dataNasc' => $dataNasc
            ]);

            // Redireciona para o login que está na mesma pasta (cadastro/)
            header("Location: login.php?cadastro=sucesso");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { 
                $error = 'E-mail já cadastrado!';
            } else {
                $error = 'Erro ao cadastrar: ' . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>Cadastro - Imperial Barbearia</title>
    <link rel="stylesheet" href="../css/cadastro.css">
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js" defer></script>
</head>
<body>
        <?php
$basePath = '../';
include '../includes/header.php';
?>

<div class="container">
    <h1>Formulário de Cadastro</h1>
    <p>Preencha todos os campos abaixo para se cadastrar.</p>
    
    <form id="cadastro" action="cadastro.php" method="post">
        <?php if (!empty($error)): ?>
            <p class="error" style="color:#ff4d4d; text-align:center; font-weight:bold; background: rgba(255, 77, 77, 0.1); padding: 10px; border-radius: 5px;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <label for="nome">Nome completo:</label>
        <input type="text" id="nome" name="nome" placeholder="Digite seu nome completo" required>
            
        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>
              
        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" placeholder="Crie uma senha" minlength="6" required>
        
        <label for="dataNasc">Data de nascimento:</label>
        <input type="date" id="dataNasc" name="dataNasc" required>
          
        <label for="telefone">Telefone:</label>
        <input type="tel" id="telefone" name="telefone" placeholder="(99) 99999-9999" required>

        <button type="submit">Enviar Cadastro</button> 

        <p class="texto">Já tem uma conta? <a href="login.php">Login</a></p>
    </form>
</div> 

   <?php
$basePath = '../';
include '../includes/footer.php';
?>
</body>
</html>