<?php
$host = "localhost";
$port = "5432";
$nomedobanco = "produtophp";
$usuario = "postgres";
$senha = "123456";

// A variável DEVE se chamar $conexao para bater com o index.php
$conexao = pg_connect("host=$host port=$port dbname=$nomedobanco user=$usuario password=$senha");

if (!$conexao) {
    die("Erro ao conectar ao banco: " . pg_last_error());
}
?>