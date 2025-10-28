<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = isset($_POST['nome']) ? htmlspecialchars(trim($_POST['nome'])) : '';

    if (empty($nome)) {
        $mensagem = "Por favor, digite seu nome.";
    } else {
        $mensagem = "Olá, $nome! Seja bem-vindo (mensagem gerada com PHP).";
    }
} else {
    $mensagem = "Acesse a página principal para enviar seu nome.";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Processamento com PHP</title>
</head>
<body>
    <p><?php echo $mensagem; ?></p>
    <a href="index.html">Voltar</a>
</body>
</html>
