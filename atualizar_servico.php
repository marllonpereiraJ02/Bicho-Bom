<?php

include_once "config/proteger.php";
include_once "config/conexao.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: listar_servicos.php");
    exit;
}

$id        = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nome      = trim($_POST["nome"] ?? '');
$descricao = trim($_POST["descricao"] ?? '');
$preco     = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);
$data      = trim($_POST["data"] ?? '');
$horario   = trim($_POST["horario"] ?? '');

if (!$id || $id <= 0 || $nome === '' || $descricao === '' || $preco === false || $preco <= 0 || $data === '' || $horario === '') {
    die("Dados inválidos para atualização. <br><a href='listar_servicos.php'>Voltar para a lista</a>");
}

try {
    $sql = "UPDATE servicos SET 
                nome = :nome, 
                descricao = :descricao, 
                preco = :preco, 
                data = :data,
                horario = :horario
            WHERE id = :id";

    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':descricao', $descricao);
    $stmt->bindValue(':preco', $preco);
    $stmt->bindValue(':data', $data);
    $stmt->bindValue(':horario', $horario);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    $stmt->execute();

    echo "Serviço atualizado com sucesso!";
} catch (PDOException $e) {
    echo "Erro ao atualizar serviço: " . $e->getMessage();
}

echo "<br><a href='listar_servicos.php'>Voltar para a lista de serviços</a>";
?>
