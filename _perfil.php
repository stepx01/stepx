<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_cliente'])) {
    echo "Você precisa estar logado.";
    exit;
}

$conn = new mysqli("localhost", "root", "root", "loja_tenis");

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$id_cliente = intval($_SESSION['id_cliente']);

$sql = "SELECT nome_cliente, email_cliente, telefone_cliente, endereco_cliente, obs_cliente
        FROM cliente
        WHERE id_cliente = $id_cliente AND status_cliente = 'ativo'
        LIMIT 1";

$result = $conn->query($sql);

if ($result && $result->num_rows === 1) {
    $cliente = $result->fetch_assoc();
    $nome     = htmlspecialchars($cliente['nome_cliente']);
    $email    = htmlspecialchars($cliente['email_cliente']);
    $telefone = htmlspecialchars($cliente['telefone_cliente']);
    $endereco = htmlspecialchars($cliente['endereco_cliente']);
    $obs      = htmlspecialchars($cliente['obs_cliente'] ?: 'Nenhuma observação');
} else {
    echo "Cliente não encontrado ou inativo.";
    exit;
}

$conn->close();
?>

<!-- Modal -->
<div class="modal fade" id="perfilModal" tabindex="-1" aria-labelledby="perfilModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg rounded-4">

      <div class="modal-header bg-gradient-primary text-white rounded-top-4 d-flex align-items-center">
        <div class="avatar rounded-circle bg-white me-3 d-flex justify-content-center align-items-center" style="width:60px; height:60px; font-size:28px; color:#0d6efd; font-weight:bold;">
          <?= strtoupper(substr($nome, 0, 1)) ?>
        </div>
        <h4 class="modal-title flex-grow-1 text-center fw-bold" id="perfilModalLabel"><?= $nome ?></h4>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>

      <div class="modal-body px-5 py-4">
        <div class="row text-secondary fs-5">
          <div class="col-md-6 mb-3">
            <p><i class="bi bi-envelope-fill me-2 text-primary"></i><strong>Email:</strong><br> <?= $email ?></p>
            <p><i class="bi bi-telephone-fill me-2 text-primary"></i><strong>Telefone:</strong><br> <?= $telefone ?></p>
          </div>
          <div class="col-md-6 mb-3">
            <p><i class="bi bi-geo-alt-fill me-2 text-primary"></i><strong>Endereço:</strong><br> <?= $endereco ?></p>
            <p><i class="bi bi-chat-left-text-fill me-2 text-primary"></i><strong>Observações:</strong><br> <?= $obs ?></p>
          </div>
        </div>
      </div>

      <div class="modal-footer justify-content-between px-5 pb-4">
        <a href="_logout.php" class="btn btn-danger shadow-sm fw-semibold rounded-pill px-4 py-2">
          <i class="bi bi-box-arrow-right me-2"></i>Sair
        </a>
        <button type="button" class="btn btn-outline-secondary shadow-sm rounded-pill px-4 py-2" data-bs-dismiss="modal">Voltar</button>
      </div>

    </div>
  </div>
</div>

<!-- Bootstrap CSS & JS + Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
  .bg-gradient-primary {
    background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
  }
  .modal-body p {
    word-wrap: break-word;
  }
  .avatar {
    user-select: none;
  }
</style>
