<?php
session_start();
// Sobe um nível para sair de 'cadastro' e achar a pasta 'includes'
require_once '../includes/config.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    function fetchUser(PDO $pdo, string $table, string $email) {
        $sql = "SELECT * FROM {$table} WHERE email = :email LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":email" => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    $usuario = fetchUser($pdo, 'cliente', $email);

    if ($usuario) {
        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['user'] = [
                'id' => $usuario['idCliente'], 
                'role' => 'cliente', 
                'nome' => $usuario['nome']
            ];
            
            // CORREÇÃO: Sobe um nível para sair de 'cadastro' e entra na pasta 'cliente'
            header('Location: ../cliente/perfil.php');
            exit;
        } else {
            $error = 'Senha incorreta!';
        }
   } else {
        $adm = fetchUser($pdo, 'admbarbeiro', $email);
        // Ajuste aqui se a senha não estiver criptografada:
        if ($adm && $senha === $adm['senha']) { 
            $_SESSION['user'] = [
                'id' => $adm['idADMbarbeiro'], 
                'role' => 'admin', 
                'nome' => $adm['nome']
            ];
            header('Location: ../admbarbeiro/perfiladm.php'); // Redireciona para o painel do admin
            exit;
        } else {
            $error = 'E-mail ou senha incorretos!';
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
    <title>Login - Imperial Barbershop</title>
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js" defer></script>
</head>
<body>
           <?php
$basePath = '../';
include '../includes/header.php';
?>

    <main class="container">
        <img src="../img/Mídia.png" alt="Logo" style="width: 150px; display: block; margin: 0 auto;">
        <h2 style="text-align: center;">Login na <span>ImperialBarbershop✂️</span></h2>
        
        <form action="login.php" method="post">
            <?php if (isset($_GET['cadastro'])): ?>
                <p style="color:#2ecc71; text-align:center; font-weight:bold;">Cadastro realizado! Faça login.</p>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <p class="error" style="color:red; text-align:center; font-weight:bold;">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>
                     
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" placeholder="Sua senha" required>

            <button type="submit" class="Botão">Entrar</button>
           
            <p style="text-align:center; margin-top:10px;">
                Novo na ImperialBarbershop? <a href="cadastro.php">Crie uma conta</a>
            </p>
        </form>
    </main>
   <?php
$basePath = '../';
include '../includes/footer.php';
?>
</body>
</html>