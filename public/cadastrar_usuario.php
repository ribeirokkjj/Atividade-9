<?php

include "../infra/conexao.php";

$nome = $_POST["nome"];
$email = $_POST["email"];

$stmt = $conexao->prepare("INSERT INTO usuarios (nome,email) VALUES (?,?)");

$stmt->bind_param("ss", $nome, $email);

$stmt->execute();

header("Location: ../public/admin.php");
?>