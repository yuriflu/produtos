<?php
include 'conexao.php'; // Aqui o PHP "puxa" a variável $conexao para cá

$sql = "SELECT idproduto, produtonome, produtopreco, produtostatus FROM produtos";

// A linha 10 que estava dando erro:
$resultado = pg_query($conexao, $sql); 

if (!$resultado) {
    die("Erro na consulta: " . pg_last_error($conexao));
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title>Lista de Produtos</title>
</head>
<body>
    <h1>Produtos</h1>

    <table border="1" cellpadding="8" cellspacing="0" width="80%">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço (R$)</th>
            <th>Status</th>
        </tr>

        <?php
        // Agora sim, o $resultado existe e pode ser percorrido
        while ($produto = pg_fetch_assoc($resultado)) {
            echo "<tr>";
            echo "<td>" . $produto['idproduto'] . "</td>";
            echo "<td>" . htmlspecialchars($produto['produtonome']) . "</td>";
            echo "<td>" . number_format($produto['produtopreco'], 2, ',', '.') . "</td>";
            // No Postgres, boolean costuma retornar 't' ou 'f'
            echo "<td>" . ($produto['produtostatus'] == 't' ? "Ativo" : "Desativado") . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

</body>
</html>

<?php
// 3. Feche a conexão usando a mesma variável do conexao.php
pg_close($conexao);
?>