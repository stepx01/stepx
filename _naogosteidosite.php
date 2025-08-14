<?php

session_start();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Feedback do Site</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="d-flex flex-column justify-content-center align-items-center vh-100 bg-light">

  <div class="text-center p-4 bg-white rounded shadow" style="max-width: 400px;">

    <h3 class="mb-4">Você não gostou do site?</h3>

    <div id="feedbackMensagem" class="mb-3" style="display:none;">
      <div class="alert alert-success">
        Obrigado pelo feedback! Trabalhamos para melhorar sempre.
      </div>
    </div>

    <div id="botoesFeedback">
      <button id="btnSim" class="btn btn-success me-3 px-4">Sim</button>
      <button id="btnNao" class="btn btn-danger px-4" data-bs-toggle="modal" data-bs-target="#modalIrNike">Não</button>
    </div>

  </div>

  <!-- Modal para ir pra Nike -->
  <div class="modal fade" id="modalIrNike" tabindex="-1" aria-labelledby="modalIrNikeLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 shadow">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="modalIrNikeLabel">Quer conferir a Nike?</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        <div class="modal-body">
          <p>Que tal visitar a seção da Nike e ver os produtos exclusivos?</p>
        </div>
        <div class="modal-footer">
          <a href="nike.php" class="btn btn-primary">Ir para Nike</a>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const btnSim = document.getElementById('btnSim');
    const feedbackMensagem = document.getElementById('feedbackMensagem');
    const botoesFeedback = document.getElementById('botoesFeedback');

    btnSim.addEventListener('click', () => {
      botoesFeedback.style.display = 'none';
      feedbackMensagem.style.display = 'block';
    });
  </script>

</body>
</html>
