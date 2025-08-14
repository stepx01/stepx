<?php 
session_start();
if (!isset($_SESSION['id_cliente'])) {
    header("Location: login.php");
    exit;
}
include '_menucima.php';
include '_perfil.php';

$conn = new mysqli("localhost", "root", "root", "loja_tenis");
if ($conn->connect_error) die("Falha na conexão: " . $conn->connect_error);

$produtoSelecionado = null;
$fotoSelecionada = null;

if (isset($_GET['produto']) && is_numeric($_GET['produto'])) {
    $idProduto = intval($_GET['produto']);
    $resP = $conn->query("SELECT * FROM produto WHERE id_produto = $idProduto AND status_produto = 'ativo'");
    if ($resP && $resP->num_rows) {
        $produtoSelecionado = $resP->fetch_assoc();
        $fotoSelecionada = $produtoSelecionado['foto_produto']
            ? 'admin/' . $produtoSelecionado['foto_produto']
            : 'imagens/placeholder.png';
        if (!file_exists(__DIR__ . '/' . $fotoSelecionada))
            $fotoSelecionada = 'imagens/placeholder.png';
    }
}

$resCat = $conn->query("SELECT id_categoria FROM categoria WHERE nome_categoria = 'Reebok' AND status_categoria='ativo'");
if ($resCat && $resCat->num_rows) {
    $idReebok = $resCat->fetch_assoc()['id_categoria'];
    $resultProdutos = $conn->query("SELECT * FROM produto WHERE id_categoria_produto=$idReebok AND status_produto='ativo'");
} else {
    $resultProdutos = false;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Catálogo Reebok</title>
  <link rel="stylesheet" href="estilonike.css"> <!-- Use seu CSS base ou crie um específico -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<div class="container py-5">
  <h2 class="text-center mb-4 text-uppercase fw-bold">Catálogo Reebok</h2>

  <?php if ($produtoSelecionado): ?>
    <div class="produto-detalhes">
      <div class="row g-4 align-items-center">
        <div class="col-md-6 text-center">
          <a href="<?=htmlspecialchars($fotoSelecionada)?>" target="_blank" title="Clique para abrir em tamanho original">
            <img src="<?=htmlspecialchars($fotoSelecionada)?>"
                 alt="<?=htmlspecialchars($produtoSelecionado['nome_produto'])?>"
                 style="max-width: 100%; height: auto; display: block; margin: 0 auto;" />
          </a>
          <small class="d-block mt-2 text-muted">Clique na imagem para abrir em resolução original</small>
        </div>
        <div class="col-md-6">
          <h2 class="fw-bold"><?=htmlspecialchars($produtoSelecionado['nome_produto'])?></h2>
          <?php 
            $ref = trim($produtoSelecionado['obs_produto'] ?: $produtoSelecionado['descricao_produto'] ?: '');
            if (!$ref) $ref = 'Referência não informada.';
          ?>
          <p><strong>Referência:</strong> <?=htmlspecialchars($ref)?></p>
          <h3 class="text-primary fw-bold mt-3">R$ <?=number_format($produtoSelecionado['preco_produto'], 2, ',', '.')?></h3>

          <p class="mt-3">
            <?php if ($produtoSelecionado['estoque_produto'] > 0): ?>
              <span class="badge bg-success fs-6">Em estoque: <?=intval($produtoSelecionado['estoque_produto'])?></span>
            <?php else: ?>
              <span class="badge bg-danger fs-6">Produto indisponível no momento</span>
            <?php endif; ?>
          </p>

          <div class="mt-4">
            <a href="reebok.php" class="btn btn-secondary me-3 px-4">Voltar</a>
            <?php if ($produtoSelecionado['estoque_produto'] > 0): ?>
              <form method="post" action="adicionar_carrinho.php" style="display:inline;">
                <input type="hidden" name="id_produto" value="<?=$produtoSelecionado['id_produto']?>" />
                <button type="submit" class="btn btn-success px-4">Adicionar ao Carrinho</button>
              </form>
            <?php else: ?>
              <button class="btn btn-secondary px-4" disabled>Indisponível</button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

  <?php else: ?>
    <?php if ($resultProdutos && $resultProdutos->num_rows > 0): ?>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php while ($p = $resultProdutos->fetch_assoc()):
          $foto = $p['foto_produto'] && file_exists(__DIR__.'/admin/'.$p['foto_produto'])
                  ? 'admin/'.$p['foto_produto'] : 'imagens/placeholder.png';
        ?>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <img src="<?=htmlspecialchars($foto)?>" class="card-img-top" alt="<?=htmlspecialchars($p['nome_produto'])?>" />
              <div class="card-body text-center">
                <h5 class="mb-2"><?=htmlspecialchars($p['nome_produto'])?></h5>
                <p class="text-primary fw-bold fs-5">R$ <?=number_format($p['preco_produto'], 2, ',', '.')?></p>
                <a href="reebok.php?produto=<?=$p['id_produto']?>" class="btn btn-outline-primary w-100">Comprar</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p class="text-center text-muted mt-5">Nenhum produto da Reebok disponível.</p>
    <?php endif; ?>
  <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
