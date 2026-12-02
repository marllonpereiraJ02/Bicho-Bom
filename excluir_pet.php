<?php

include_once "config/proteger.php";
include_once "config/conexao.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: listar_pets.php");
    exit;
}

try {
    $stmtBusca = $conexao->prepare("SELECT foto FROM pets WHERE id = :id");
    $stmtBusca->execute([':id' => $id]);
    $pet = $stmtBusca->fetch(PDO::FETCH_ASSOC);

    if (!$pet) {
        echo "Pet não encontrado.";
        echo "<br><a href='listar_pets.php'>Voltar para a lista de pets</a>";
        exit;
    }

    $sql = "DELETE FROM pets WHERE id = :id";
    $stmt = $conexao->prepare($sql);

    if ($stmt->execute([':id' => $id])) {
        if (!empty($pet['foto']) && file_exists("uploads/" . $pet['foto'])) {
            unlink("uploads/" . $pet['foto']);
        }
        echo "Pet excluído com sucesso!";
    } else {
        echo "Erro ao excluir pet.";
    }
} catch (PDOException $e) {
    echo "Erro ao excluir pet: " . $e->getMessage();
}

echo "<br><a href='listar_pets.php'>Voltar para a lista de pets</a>";
?>
