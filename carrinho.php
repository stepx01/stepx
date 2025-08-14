<?php
session_start();

if (!isset($_SESSION['id_cliente'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "root", "loja_tenis");
if ($conn->connect_error) die("Erro na conexão: " . $conn->connect_error);

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$idsProdutos = array_keys($_SESSION['carrinho']);
$produtosCarrinho = [];

if (count($idsProdutos) > 0) {
    $ids = implode(',', array_map('intval', $idsProdutos));
    $sql = "SELECT * FROM produto WHERE id_produto IN ($ids)";
    $res = $conn->query($sql);
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $produtosCarrinho[$row['id_produto']] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Seu Carrinho de Compras</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="produtocarrinho.css">
</head>
<body>

<div class="container py-5">
  <h1 class="text-center mb-4">Seu Carrinho</h1>

  <?php if (empty($produtosCarrinho)): ?>
    <div class="alert alert-info text-center fs-5">
      Seu carrinho está vazio.
    </div>
  <?php else: ?>
    <?php 
    $totalGeral = 0;
    foreach ($produtosCarrinho as $id => $produto):
      $quantidade = $_SESSION['carrinho'][$id];
      $totalProduto = $produto['preco_produto'] * $quantidade;
      $totalGeral += $totalProduto;
    ?>
    <div class="card-produto mb-3 p-3 border rounded">
      <div class="info-produto">
        <h3><?=htmlspecialchars($produto['nome_produto'])?></h3>
        <div><strong>Preço:</strong> R$ <?=number_format($produto['preco_produto'], 2, ',', '.')?></div>
        <div><strong>Quantidade:</strong> <?=intval($quantidade)?></div>
        <div><strong>Total:</strong> R$ <?=number_format($totalProduto, 2, ',', '.')?></div>
      </div>
      <form method="post" action="remover_carrinho.php" onsubmit="return confirm('Remover este produto do carrinho?');" class="mt-2">
        <button type="submit" class="btn btn-danger btn-sm" name="id_produto" value="<?=$id?>">Remover</button>
      </form>
    </div>
    <?php endforeach; ?>

    <div class="total-geral text-end fw-bold fs-5 my-4">
      Total Geral: R$ <?=number_format($totalGeral, 2, ',', '.')?>
    </div>

    <div class="text-center d-flex gap-3 justify-content-center">
      <a href="finalizar_pedido.php" class="btn btn-success px-4">Finalizar Pedido</a>
    </div>
  <?php endif; ?>

  <div class="text-center mt-5">
    <a href="dashboard.php" class="btn btn-primary btn-lg px-5">Voltar às Compras</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
