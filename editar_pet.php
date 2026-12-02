<?php

include_once "config/proteger.php";
include_once "config/conexao.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: listar_pets.php");
    exit;
}

$sql = "SELECT * FROM pets WHERE id = :id";
$stmt = $conexao->prepare($sql);
$stmt->execute([':id' => $id]);

$pet = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pet) {
    header("Location: listar_pets.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pet | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <img src="logo.png" alt="Logo Bicho Bom" class="logo-pequena">
        <h1>Bicho Bom</h1>
        <p class="subtitulo">Editar Cadastro do Pet</p>

        <div class="formulario">

            <h2>Alterar Dados do Pet</h2>

            <form action="atualizar_pet.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?php echo (int) $pet["id"]; ?>">

                <label for="nome">Nome do pet:</label>
                <input type="text" id="nome" name="nome"
                       value="<?php echo htmlspecialchars($pet["nome"]); ?>"
                       required>

                <label for="dono">Dono (nome do cliente):</label>
                <input type="text" id="dono" name="dono"
                       value="<?php echo htmlspecialchars($pet["dono"]); ?>"
                       required>

                <label for="especie">Espécie:</label>
                <select id="especie" name="especie" required>
                    <option value="">Selecione a espécie</option>
                    <option value="Cachorro" <?php if ($pet["especie"] == "Cachorro") echo "selected"; ?>>Cachorro</option>
                    <option value="Gato" <?php if ($pet["especie"] == "Gato") echo "selected"; ?>>Gato</option>
                    <option value="Ave" <?php if ($pet["especie"] == "Ave") echo "selected"; ?>>Ave</option>
                    <option value="Roedor" <?php if ($pet["especie"] == "Roedor") echo "selected"; ?>>Roedor</option>
                    <option value="Outro" <?php if ($pet["especie"] == "Outro") echo "selected"; ?>>Outro</option>
                </select>

                <label for="raca">Raça:</label>
                <input type="text" id="raca" name="raca"
                       value="<?php echo htmlspecialchars($pet["raca"]); ?>"
                       required>

                <label for="sexo">Sexo:</label>
                <select id="sexo" name="sexo" required>
                    <option value="">Selecione o sexo</option>
                    <option value="Macho" <?php if ($pet["sexo"] == "Macho") echo "selected"; ?>>Macho</option>
                    <option value="Fêmea" <?php if ($pet["sexo"] == "Fêmea") echo "selected"; ?>>Fêmea</option>
                </select>

                <label for="idade">Idade (anos):</label>
                <input type="number" id="idade" name="idade"
                       min="0"
                       value="<?php echo (int) $pet["idade"]; ?>"
                       required>

                <label>Foto atual:</label>
                <?php if (!empty($pet["foto"]) && file_exists("uploads/" . $pet["foto"])): ?>
                    <div style="margin-bottom: 10px;">
                        <img class="thumb-pet" src="uploads/<?php echo htmlspecialchars($pet["foto"]); ?>" alt="Foto atual do pet">
                    </div>
                <?php else: ?>
                    <p style="color: #666; font-size: 13px;">Sem foto cadastrada.</p>
                <?php endif; ?>

                <label for="foto">Alterar foto (opcional - JPG, PNG, WEBP, GIF até 2 MB):</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp,image/gif">

                <button type="submit">Salvar Alterações</button>

            </form>

            <a href="listar_pets.php" class="botao secundario">Cancelar e Voltar</a>

        </div>

        <p class="rodape">Bicho Bom Pet Shop © 2026</p>

    </div>

</body>
</html>
