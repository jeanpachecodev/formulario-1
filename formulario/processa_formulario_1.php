<?php
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$dataNasc = $_POST['dataNasc'];
$telefone = $_POST['telefone'];
$genero = $_POST['genero'];
$curso = $_POST['curso'];
$mensagem = $_POST['mensagem'];
$termos = isset($_POST['termos']) ? 'Aceito' : 'Não aceito';
$interesses = isset($_POST['interesses']) ? $_POST['interesses'] : [];

echo "<h1>Dados Recebidos:</h1>";
echo "$nome</br>";
echo "$email</br>";
echo "$senha</br>";
echo "$dataNasc</br>";
echo "$telefone</br>";
echo "$genero</br>";
echo "$curso</br>";
echo "$termos</br>";
echo implode(",", $interesses) . "</br>";

?>