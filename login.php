<?php

session_start();
include_once "config/conexao.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.html");
    exit;
}

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($email === '' || $senha === '') {
    die("Preencha o e-mail e a senha. <br><a href='login.html'>Voltar</a>");
}

try {
    $sql = "SELECT id, nome, email, senha FROM funcionarios WHERE email = :email LIMIT 1";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([':email' => $email]);
    $funcionario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($funcionario && password_verify($senha, $funcionario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['funcionario_id'] = $funcionario['id'];
        $_SESSION['funcionario_nome'] = $funcionario['nome'];

        header("Location: index.php");
        exit;
    } else {
        echo "E-mail ou senha inválidos. <br><a href='login.html'>Tentar novamente</a>";
    }
} catch (PDOException $e) {
    echo "Erro ao realizar login: " . $e->getMessage();
}
?>
