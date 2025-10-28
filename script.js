function mostrarMensagem() {
  const nome = document.getElementById("nomeJS").value;
  const mensagem = document.getElementById("mensagemJS");

  if (nome === "") {
    mensagem.innerHTML = "Por favor, digite seu nome.";
  } else {
    mensagem.innerHTML = "Olá, " + nome + "! Seja bem-vindo (mensagem gerada com JavaScript).";
  }
}