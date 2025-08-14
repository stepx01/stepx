<?php
session_start();
if (!isset($_SESSION['id_cliente'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "root", "loja_tenis");
if ($conn->connect_error) die("Falha na conexão: " . $conn->connect_error);

$sql = "
SELECT p.id_pedido, c.nome_cliente, c.endereco_cliente,
       prod.nome_produto, p.quantidade_pedido, p.valor_total_pedido,
       p.forma_pagamento, p.data_pedido_pedido, p.status_pedido
FROM pedido p
JOIN cliente c ON p.id_cliente_pedido = c.id_cliente
JOIN produto prod ON p.id_produto_pedido = prod.id_produto
ORDER BY p.data_pedido_pedido DESC
";
$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Central de Pedidos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .header-title {
      font-weight: bold;
      text-transform: uppercase;
      color: #333;
    }
    .card-custom {
      box-shadow: 0 0 15px rgba(0,0,0,0.05);
    }
    .table td, .table th {
      vertical-align: middle;
    }
    .badge-status {
      font-size: 0.9rem;
      padding: 0.5em 0.75em;
    }
    .endereco {
      font-size: 0.85rem;
      color: #555;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="text-center mb-4">
    <h1 class="header-title">Central de Pedidos</h1>
    <p class="text-muted">Veja os pedidos feitos pelos clientes com endereço de entrega.</p>
  </div>

  <div class="card card-custom">
    <div class="card-body">
      <?php if ($res && $res->num_rows > 0): ?>
        <div class="table-responsive">
          <table class="table table-hover table-bordered align-middle">
            <thead class="table-dark">
              <tr>
                <th><i class="bi bi-receipt"></i> Pedido</th>
                <th><i class="bi bi-person-circle"></i> Cliente e Endereço</th>
                <th><i class="bi bi-bag"></i> Produto</th>
                <th>Qtd</th>
                <th><i class="bi bi-cash-coin"></i> Total</th>
                <th><i class="bi bi-credit-card"></i> Pagamento</th>
                <th><i class="bi bi-calendar-event"></i> Data</th>
                <th><i class="bi bi-info-circle"></i> Status</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $res->fetch_assoc()): ?>
              <tr>
                <td>#<?= $row['id_pedido'] ?></td>
                <td>
                  <strong><?= htmlspecialchars($row['nome_cliente']) ?></strong><br>
                  <span class="endereco"><i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($row['endereco_cliente']) ?></span>
                </td>
                <td><?= htmlspecialchars($row['nome_produto']) ?></td>
                <td class="text-center"><?= $row['quantidade_pedido'] ?></td>
                <td>R$ <?= number_format($row['valor_total_pedido'], 2, ',', '.') ?></td>
                <td class="text-capitalize"><?= htmlspecialchars($row['forma_pagamento']) ?></td>
                <td><?= date("d/m/Y H:i", strtotime($row['data_pedido_pedido'])) ?></td>
                <td>
                  <?php
                    $status = strtolower($row['status_pedido']);
                    $badgeClass = match($status) {
                      'ativo' => 'bg-success',
                      'cancelado' => 'bg-danger',
                      'pendente' => 'bg-warning text-dark',
                      default => 'bg-secondary'
                    };
                  ?>
                  <span class="badge <?= $badgeClass ?> badge-status"><?= ucfirst($status) ?></span>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p class="text-center text-muted">Nenhum pedido foi encontrado no sistema.</p>
      <?php endif; ?>
    </div>
  </div>


</body>
</html>
