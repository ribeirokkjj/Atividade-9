<?php

include "../infra/conexao.php";

$nome = $_POST["nome"];
$animal = $_POST["animal"];
$raca = $_POST["raca"];
$idade = $_POST["idade"];

$stmt = $conexao->prepare("INSERT INTO animais (nome,animal,raca,idade) VALUES (?,?,?,?)");

$stmt->bind_param("sssi", $nome, $animal, $raca, $idade);

$stmt->execute();

header("Location: ../public/admin.php");
?>