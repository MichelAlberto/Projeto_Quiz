<?php
session_start();
$_SESSION['pontos'] = 0; 
$_SESSION['questao'] = 0; 
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Quiz do Mengão</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body style="background-image: url(imagens/flamengo.jpg);  background-size: cover">
  <main >
    <h1>Bem-vindo ao Quiz do Mengão</h1>
    <p>Conhece mesmo a seleção Carioca?</p>
    <a class="btn" href="quiz.php">Iniciar Quiz</a>
  </main>
</body>
</html>
