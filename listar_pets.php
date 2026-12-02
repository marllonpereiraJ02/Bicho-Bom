<?php

include_once "config/proteger.php";
include_once "config/conexao.php";

$pesquisa = isset($_GET["pesquisa"]) ? trim($_GET["pesquisa"]) : "";

$sql = "SELECT * FROM pets 
        WHERE nome LIKE :pesquisa OR dono LIKE :pesquisa OR especie LIKE :pesquisa OR raca LIKE :pesquisa 
        ORDER BY id DESC";

$resultado = $conexao->prepare($sql);
$resultado->execute([':pesquisa' => "%$pesquisa%"]);
$pets = $resultado->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pets Cadastrados | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <img src="logo.png" alt="Logo Bicho Bom" class="logo-pequena">
        <h1>Bicho Bom</h1>
        <p class="subtitulo">Pets cadastrados na clínica</p>

        <div class="topo-usuario">
            <span>Olá, <strong><?php echo htmlspecialchars($_SESSION['funcionario_nome'] ?? 'Funcionário'); ?></strong></span>
            <span>|</span>
            <a href="index.php">Painel</a>
            <span>|</span>
            <a href="logout.php" class="link-sair">Sair</a>
        </div>

        <div class="formulario">

            <h2>Lista de Pets</h2>

            <form action="listar_pets.php" method="GET" class="form-busca">
                <input type="text" name="pesquisa" 
                       value="<?php echo htmlspecialchars($pesquisa); ?>" 
                       placeholder="Pesquisar por pet, dono, espécie ou raça...">
                <button type="submit">Buscar</button>
                <a href="listar_pets.php">Limpar</a>
            </form>

            <div class="tabela-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nome</th>
                            <th>Dono</th>
                            <th>Espécie</th>
                            <th>Raça</th>
                            <th>Sexo</th>
                            <th>Idade</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($pets) > 0): ?>
                            <?php foreach ($pets as $pet): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($pet["foto"]) && file_exists("uploads/" . $pet["foto"])): ?>
                                            <img class="thumb-pet" src="uploads/<?php echo htmlspecialchars($pet["foto"]); ?>" alt="Foto do pet">
                                        <?php else: ?>
                                            <span>Sem foto</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($pet["nome"]); ?></td>
                                    <td><?php echo htmlspecialchars($pet["dono"]); ?></td>
                                    <td><?php echo htmlspecialchars($pet["especie"]); ?></td>
                                    <td><?php echo htmlspecialchars($pet["raca"]); ?></td>
                                    <td><?php echo htmlspecialchars($pet["sexo"]); ?></td>
                                    <td><?php echo (int) $pet["idade"]; ?> ano(s)</td>
                                    <td class="acoes">
                                        <a href="editar_pet.php?id=<?php echo (int) $pet["id"]; ?>">Editar</a>
                                        |
                                        <a href="excluir_pet.php?id=<?php echo (int) $pet["id"]; ?>"
                                           onclick="return confirm('Tem certeza que deseja excluir este pet?')">Excluir</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 20px;">
                                    Nenhum pet encontrado.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <a href="cadastrar_pet.html" class="botao">Cadastrar Novo Pet</a>
            <a href="index.php" class="botao secundario">Voltar ao Painel</a>

        </div>

        <p class="rodape">Bicho Bom Pet Shop © 2026</p>

    </div>

</body>
</html>
