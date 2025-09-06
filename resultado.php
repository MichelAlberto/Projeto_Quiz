<?php
session_start();
$pontos = $_SESSION['pontos'] ?? 0;
$total = $_SESSION['questao'] ?? 0;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Resultado</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body style="background-image: url(imagens/flamengo.jpg);  background-size: cover">
  <main >
    <h1>Resultado Final</h1>
    <p>Você acertou <strong><?php echo $pontos; ?></strong> de <strong><?php echo $total; ?></strong> perguntas.</p>
    <a class="btn" href="index.php">Reiniciar Quiz</a>
  </main>
</body>
</html>
