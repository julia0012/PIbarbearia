<?php
require_once '../includes/config.php';
require_once '../includes/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome     = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email    = $_POST['email'];
    $assunto  = $_POST['assunto'];
    $mensagem = $_POST['mensagem'];

    try {
        $sql = "INSERT INTO contato (nome, telefone, email, assunto, mensagem) 
                VALUES (:nome, :telefone, :email, :assunto, :mensagem)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':telefone', $telefone);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':assunto', $assunto);
        $stmt->bindParam(':mensagem', $mensagem);

        if ($stmt->execute()) {
            // SUCESSO: Volta para a home avisando que deu certo
            header("Location: ../index.php?msg=sucesso#contato");
            exit;
        }
    } catch (PDOException $e) {
        // ERRO: Volta para a home avisando que deu erro
        header("Location: ../index.php?msg=erro#contato");
        exit;
    }
} else {
    header("Location: ../index.php");
    exit;
}
?>