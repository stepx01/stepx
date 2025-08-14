<?php
session_start();
if (!isset($_SESSION['id_cliente'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Pedido Confirmado</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container py-5 text-center">
  <h1 class="text-success">✅ Pedido Confirmado!</h1>
  <p class="lead">Obrigado pela sua compra. Em breve, seu pedido será processado.</p>
  <a href="dashboard.php" class="btn btn-primary mt-3">Voltar à Loja</a>
</div>
</body>
</html>
