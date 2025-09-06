<?php
session_start();
include("perguntas.php");

if (!isset($_SESSION['questao'])) {
    $_SESSION['questao'] = 0;
    $_SESSION['pontos'] = 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resposta = $_POST['resposta'];
    $questaoAtual = $_SESSION['questao'];

    if ($resposta == $perguntas[$questaoAtual]['resposta']) {
        $_SESSION['pontos']++;
    }

    $_SESSION['questao']++;
}

if ($_SESSION['questao'] >= count($perguntas)) {
    header("Location: resultado.php");
    exit();
}

$questaoAtual = $_SESSION['questao'];
$questao = $perguntas[$questaoAtual];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Quiz</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body style="background-image: url(imagens/flamengo.jpg);  background-size: cover">
  <main>
    <h2>Pergunta <?php echo $questaoAtual + 1; ?> de <?php echo count($perguntas); ?></h2>
    <p><?php echo $questao['pergunta']; ?></p>

    <form method="post">
      <?php foreach ($questao['opcoes'] as $i => $opcao): ?>
        <label>
          <input type="radio" name="resposta" value="<?php echo $i; ?>" required>
          <?php echo htmlspecialchars($opcao); ?>
        </label><br>
      <?php endforeach; ?>
      <button type="submit">Responder</button>
    </form>
  </main>
</body>
</html>
