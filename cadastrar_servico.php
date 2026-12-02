<?php

include_once "config/proteger.php";
include_once "config/conexao.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cadastrar_servico.html");
    exit;
}

$nome      = trim($_POST['nome'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$preco     = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);
$data      = trim($_POST['data'] ?? '');
$horario   = trim($_POST['horario'] ?? '');

if ($nome === '' || $descricao === '' || $preco === false || $preco <= 0 || $data === '' || $horario === '') {
    die("Preencha todos os campos corretamente. <br><a href='cadastrar_servico.html'>Voltar</a>");
}

try {
    $sql = "INSERT INTO servicos (nome, descricao, preco, data, horario) 
            VALUES (:nome, :descricao, :preco, :data, :horario)";
    $stmt = $conexao->prepare($sql);

    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':descricao', $descricao);
    $stmt->bindValue(':preco', $preco);
    $stmt->bindValue(':data', $data);
    $stmt->bindValue(':horario', $horario);

    $stmt->execute();

    echo "Serviço cadastrado com sucesso!";
} catch (PDOException $e) {
    echo "Erro ao cadastrar serviço: " . $e->getMessage();
}

echo "<br><a href='cadastrar_servico.html'>Cadastrar outro</a> | <a href='listar_servicos.php'>Ver lista de serviços</a>";
?>
