<?php

include_once "config/proteger.php";
include_once "config/conexao.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: listar_servicos.php");
    exit;
}

$sql = "SELECT * FROM servicos WHERE id = :id";
$stmt = $conexao->prepare($sql);
$stmt->execute([':id' => $id]);

$servico = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$servico) {
    header("Location: listar_servicos.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Serviço | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <img src="logo.png" alt="Logo Bicho Bom" class="logo-pequena">
        <h1>Bicho Bom</h1>
        <p class="subtitulo">Editar Serviço</p>

        <div class="formulario">

            <h2>Alterar Serviço</h2>

            <form action="atualizar_servico.php" method="POST">

                <input type="hidden" name="id" value="<?php echo (int) $servico["id"]; ?>">

                <label for="nome">Nome do serviço:</label>
                <input type="text" id="nome" name="nome"
                       value="<?php echo htmlspecialchars($servico["nome"]); ?>"
                       required>

                <label for="descricao">Descrição:</label>
                <input type="text" id="descricao" name="descricao"
                       value="<?php echo htmlspecialchars($servico["descricao"]); ?>"
                       required>

                <label for="preco">Preço (R$):</label>
                <input type="number" id="preco" name="preco"
                       min="0.01" step="0.01"
                       value="<?php echo htmlspecialchars($servico["preco"]); ?>"
                       required>

                <label for="data">Data:</label>
                <input type="date" id="data" name="data"
                       value="<?php echo htmlspecialchars($servico["data"]); ?>"
                       required>

                <label for="horario">Horário:</label>
                <input type="time" id="horario" name="horario"
                       value="<?php echo htmlspecialchars($servico["horario"]); ?>"
                       required>

                <button type="submit">Salvar Alterações</button>

            </form>

            <a href="listar_servicos.php" class="botao secundario">Cancelar e Voltar</a>

        </div>

        <p class="rodape">Bicho Bom Pet Shop © 2026</p>

    </div>

</body>
</html>
