<?php

include_once "config/proteger.php";
include_once "config/conexao.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cadastrar_pet.html");
    exit;
}

$nome    = trim($_POST['nome'] ?? '');
$dono    = trim($_POST['dono'] ?? '');
$especie = trim($_POST['especie'] ?? '');
$raca    = trim($_POST['raca'] ?? '');
$sexo    = trim($_POST['sexo'] ?? '');
$idade   = filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT);

if ($nome === '' || $dono === '' || $especie === '' || $raca === '' || $sexo === '' || $idade === false || $idade < 0) {
    die("Preencha todos os campos obrigatórios corretamente. <br><a href='cadastrar_pet.html'>Voltar</a>");
}

$nomeFoto = null;
$diretorioDestino = 'uploads/';

// Upload opcional ou obrigatório (conforme tabela foto pode ser NULL, mas valida se enviado)
if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        $erroUpload = $_FILES['foto']['error'];
        if ($erroUpload === UPLOAD_ERR_INI_SIZE || $erroUpload === UPLOAD_ERR_FORM_SIZE) {
            die("O tamanho da foto excede o limite permitido pelo servidor. <br><a href='cadastrar_pet.html'>Voltar</a>");
        }
        die("Erro ao enviar a foto. Tente novamente. <br><a href='cadastrar_pet.html'>Voltar</a>");
    }

    if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        die("O tamanho da foto é muito grande (máximo de 2 MB). <br><a href='cadastrar_pet.html'>Voltar</a>");
    }

    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoesPermitidas)) {
        die("Formato não permitido. Envie uma imagem JPG, PNG, WEBP ou GIF. <br><a href='cadastrar_pet.html'>Voltar</a>");
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeReal = finfo_file($finfo, $_FILES['foto']['tmp_name']);
    finfo_close($finfo);

    $mimesPermitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (!in_array($mimeReal, $mimesPermitidos)) {
        die("O arquivo enviado não é uma imagem válida. <br><a href='cadastrar_pet.html'>Voltar</a>");
    }

    if (!is_dir($diretorioDestino)) {
        mkdir($diretorioDestino, 0755, true);
    }

    $nomeFoto = uniqid("Pet_") . '.' . $extensao;

    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $diretorioDestino . $nomeFoto)) {
        die("Falha ao salvar a foto no servidor. <br><a href='cadastrar_pet.html'>Voltar</a>");
    }
}

try {
    $sql = "INSERT INTO pets (nome, dono, especie, raca, sexo, idade, foto) 
            VALUES (:nome, :dono, :especie, :raca, :sexo, :idade, :foto)";
    $stmt = $conexao->prepare($sql);

    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':dono', $dono);
    $stmt->bindValue(':especie', $especie);
    $stmt->bindValue(':raca', $raca);
    $stmt->bindValue(':sexo', $sexo);
    $stmt->bindValue(':idade', $idade, PDO::PARAM_INT);
    $stmt->bindValue(':foto', $nomeFoto, $nomeFoto === null ? PDO::PARAM_NULL : PDO::PARAM_STR);

    $stmt->execute();

    echo "Pet cadastrado com sucesso!";
} catch (PDOException $e) {
    if ($nomeFoto !== null && file_exists($diretorioDestino . $nomeFoto)) {
        unlink($diretorioDestino . $nomeFoto);
    }
    echo "Erro ao cadastrar pet: " . $e->getMessage();
}

echo "<br><a href='cadastrar_pet.html'>Cadastrar outro pet</a> | <a href='listar_pets.php'>Ver lista de pets</a>";
?>
