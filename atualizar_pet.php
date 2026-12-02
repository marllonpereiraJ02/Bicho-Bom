<?php

include_once "config/proteger.php";
include_once "config/conexao.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: listar_pets.php");
    exit;
}

$id      = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nome    = trim($_POST["nome"] ?? '');
$dono    = trim($_POST["dono"] ?? '');
$especie = trim($_POST["especie"] ?? '');
$raca    = trim($_POST["raca"] ?? '');
$sexo    = trim($_POST["sexo"] ?? '');
$idade   = filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT);

if (!$id || $id <= 0 || $nome === '' || $dono === '' || $especie === '' || $raca === '' || $sexo === '' || $idade === false || $idade < 0) {
    die("Dados inválidos para atualização. <br><a href='listar_pets.php'>Voltar para a lista</a>");
}

try {
    $stmtBusca = $conexao->prepare("SELECT foto FROM pets WHERE id = :id");
    $stmtBusca->execute([':id' => $id]);
    $petAtual = $stmtBusca->fetch(PDO::FETCH_ASSOC);

    if (!$petAtual) {
        die("Pet não encontrado. <br><a href='listar_pets.php'>Voltar para a lista</a>");
    }

    $nomeFoto = $petAtual['foto'];
    $novaFotoSalva = false;
    $diretorioDestino = 'uploads/';

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            die("Erro no upload da nova foto. <br><a href='listar_pets.php'>Voltar</a>");
        }

        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            die("A nova foto ultrapassa o limite de 2 MB. <br><a href='listar_pets.php'>Voltar</a>");
        }

        $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeReal = finfo_file($finfo, $_FILES['foto']['tmp_name']);
        finfo_close($finfo);

        $mimesPermitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (!in_array($extensao, $extensoesPermitidas) || !in_array($mimeReal, $mimesPermitidos)) {
            die("Formato de imagem inválido. Use JPG, PNG, WEBP ou GIF. <br><a href='listar_pets.php'>Voltar</a>");
        }

        if (!is_dir($diretorioDestino)) {
            mkdir($diretorioDestino, 0755, true);
        }

        $novoNome = uniqid("Pet_") . '.' . $extensao;

        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $diretorioDestino . $novoNome)) {
            die("Falha ao salvar a nova foto. <br><a href='listar_pets.php'>Voltar</a>");
        }

        $nomeFoto = $novoNome;
        $novaFotoSalva = true;
    }

    $sql = "UPDATE pets SET 
                nome = :nome, 
                dono = :dono, 
                especie = :especie, 
                raca = :raca,
                sexo = :sexo,
                idade = :idade,
                foto = :foto
            WHERE id = :id";

    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':dono', $dono);
    $stmt->bindValue(':especie', $especie);
    $stmt->bindValue(':raca', $raca);
    $stmt->bindValue(':sexo', $sexo);
    $stmt->bindValue(':idade', $idade, PDO::PARAM_INT);
    $stmt->bindValue(':foto', $nomeFoto, $nomeFoto === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    $stmt->execute();

    if ($novaFotoSalva && !empty($petAtual['foto']) && file_exists($diretorioDestino . $petAtual['foto'])) {
        unlink($diretorioDestino . $petAtual['foto']);
    }

    echo "Dados do pet atualizados com sucesso!";
} catch (PDOException $e) {
    echo "Erro ao atualizar pet: " . $e->getMessage();
}

echo "<br><a href='listar_pets.php'>Voltar para a lista de pets</a>";
?>
