<?php
include_once "config/proteger.php";
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Principal | Bicho Bom Pet Shop</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <img src="logo.png" alt="Logo Bicho Bom" class="logo">
        <h1>Bicho Bom Pet Shop</h1>
        <p class="subtitulo">Bem-vindo, <strong><?php echo htmlspecialchars($_SESSION['funcionario_nome'] ?? 'Funcionário'); ?></strong>!</p>

        <div class="formulario">
            <h2>Menu Principal</h2>

            <div class="menu-grid">
                <a href="cadastrar_servico.html" class="botao">Cadastrar Serviço</a>
                <a href="listar_servicos.php" class="botao">Listar Serviços</a>
                <a href="cadastrar_pet.html" class="botao">Cadastrar Pet</a>
                <a href="listar_pets.php" class="botao">Listar Pets</a>
                <a href="sobre.html" class="botao secundario">Sobre a Bicho Bom</a>
                <a href="logout.php" class="botao sair">Sair</a>
            </div>
        </div>

        <p class="rodape">Bicho Bom Pet Shop © 2026 | Dra. Juliana</p>

    </div>

</body>
</html>
