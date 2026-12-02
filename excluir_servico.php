<?php

include_once "config/proteger.php";
include_once "config/conexao.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: listar_servicos.php");
    exit;
}

try {
    $sql = "DELETE FROM servicos WHERE id = :id";
    $stmt = $conexao->prepare($sql);

    if ($stmt->execute([':id' => $id])) {
        echo "Serviço excluído com sucesso!";
    } else {
        echo "Erro ao excluir serviço.";
    }
} catch (PDOException $e) {
    echo "Erro ao excluir serviço: " . $e->getMessage();
}

echo "<br><a href='listar_servicos.php'>Voltar para a lista de serviços</a>";
?>
