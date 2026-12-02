<?php

include_once "config/proteger.php";
include_once "config/conexao.php";

$pesquisa = isset($_GET["pesquisa"]) ? trim($_GET["pesquisa"]) : "";

$sql = "SELECT * FROM servicos 
        WHERE nome LIKE :pesquisa OR descricao LIKE :pesquisa 
        ORDER BY data ASC, horario ASC";

$resultado = $conexao->prepare($sql);
$resultado->execute([':pesquisa' => "%$pesquisa%"]);
$servicos = $resultado->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviços | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <img src="logo.png" alt="Logo Bicho Bom" class="logo-pequena">
        <h1>Bicho Bom</h1>
        <p class="subtitulo">Serviços cadastrados e agendados</p>

        <div class="topo-usuario">
            <span>Olá, <strong><?php echo htmlspecialchars($_SESSION['funcionario_nome'] ?? 'Funcionário'); ?></strong></span>
            <span>|</span>
            <a href="index.php">Painel</a>
            <span>|</span>
            <a href="logout.php" class="link-sair">Sair</a>
        </div>

        <div class="formulario">

            <h2>Lista de Serviços</h2>

            <form action="listar_servicos.php" method="GET" class="form-busca">
                <input type="text" name="pesquisa" 
                       value="<?php echo htmlspecialchars($pesquisa); ?>" 
                       placeholder="Pesquisar serviços...">
                <button type="submit">Buscar</button>
                <a href="listar_servicos.php">Limpar</a>
            </form>

            <div class="tabela-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Preço</th>
                            <th>Data</th>
                            <th>Horário</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($servicos) > 0): ?>
                            <?php foreach ($servicos as $servico): ?>
                                <tr>
                                    <td><?php echo (int) $servico["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($servico["nome"]); ?></td>
                                    <td><?php echo htmlspecialchars($servico["descricao"]); ?></td>
                                    <td>R$ <?php echo number_format((float) $servico["preco"], 2, ",", "."); ?></td>
                                    <td><?php echo date("d/m/Y", strtotime($servico["data"])); ?></td>
                                    <td><?php echo substr(htmlspecialchars($servico["horario"]), 0, 5); ?></td>
                                    <td class="acoes">
                                        <a href="editar_servico.php?id=<?php echo (int) $servico["id"]; ?>">Editar</a>
                                        |
                                        <a href="excluir_servico.php?id=<?php echo (int) $servico["id"]; ?>"
                                           onclick="return confirm('Tem certeza que deseja excluir este serviço?')">Excluir</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 20px;">
                                    Nenhum serviço encontrado.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <a href="cadastrar_servico.html" class="botao">Cadastrar Novo Serviço</a>
            <a href="index.php" class="botao secundario">Voltar ao Painel</a>

        </div>

        <p class="rodape">Bicho Bom Pet Shop © 2026</p>

    </div>

</body>
</html>
