<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Processamento com PHP</title>
</head>
<body>
  <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $nome = htmlspecialchars($_POST['nome']);
      if (empty($nome)) {
        echo "<p>Por favor, digite seu nome.</p>";
      } else {
        echo "<p>Olá, $nome! Seja bem-vindo (mensagem gerada com PHP).</p>";
      }
    }
  ?>
  <a href="index.html">Voltar</a>
</body>
</html>