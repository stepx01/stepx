<?php
session_start();
$conn = new mysqli("localhost", "root", "root", "loja_tenis");
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$msg = "";
$erro = "";
$produto = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_produto'])) {
    $id = intval($_POST['id_produto']);
    // Buscar produto
    $res = $conn->query("SELECT * FROM produto WHERE id_produto = $id");
    if ($res && $res->num_rows > 0) {
        $produto = $res->fetch_assoc();
        // Se confirmar exclusão
        if (isset($_POST['confirm_delete']) && $_POST['confirm_delete'] === 'yes') {
            // Deletar imagem do upload se existir
            if ($produto['foto_produto'] && file_exists(__DIR__ . '/' . $produto['foto_produto'])) {
                unlink(__DIR__ . '/' . $produto['foto_produto']);
            }
            // Deletar produto
            $del = $conn->query("DELETE FROM produto WHERE id_produto = $id");
            if ($del) {
                $msg = "Produto deletado com sucesso.";
                $produto = null;
            } else {
                $erro = "Erro ao deletar produto: " . $conn->error;
            }
        }
    } else {
        $erro = "Produto não encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Admin - Deletar Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container my-5">
    <h1 class="mb-4">Deletar Produto</h1>

    <?php if ($msg): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>
    <?php if ($erro): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <?php if (!$produto): ?>
        <form method="post" class="mb-4">
            <div class="mb-3">
                <label for="id_produto" class="form-label">Digite o ID do produto para buscar</label>
                <input type="number" id="id_produto" name="id_produto" class="form-control" min="1" required />
            </div>
            <button type="submit" class="btn btn-primary">Buscar Produto</button>
        </form>
    <?php else: ?>
        <div class="card mb-4 shadow-sm">
            <?php if ($produto['foto_produto'] && file_exists(__DIR__ . '/' . $produto['foto_produto'])): ?>
                <img src="<?php echo htmlspecialchars($produto['foto_produto']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($produto['nome_produto']); ?>">
            <?php else: ?>
                <img src="imagens/placeholder.png" class="card-img-top" alt="Sem imagem">
            <?php endif; ?>
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($produto['nome_produto']); ?></h5>
                <p class="card-text"><?php echo nl2br(htmlspecialchars($produto['descricao_produto'])); ?></p>
                <p class="card-text">Preço: R$ <?php echo number_format($produto['preco_produto'], 2, ',', '.'); ?></p>
                <p class="card-text">Estoque: <?php echo intval($produto['estoque_produto']); ?></p>

                <form method="post" onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                    <input type="hidden" name="id_produto" value="<?php echo intval($produto['id_produto']); ?>" />
                    <input type="hidden" name="confirm_delete" value="yes" />
                    <button type="submit" class="btn btn-danger">Confirmar Exclusão</button>
                    <a href="admindelete.php" class="btn btn-secondary ms-2">Cancelar</a>
                </form>
            </div>
        </div>
    <?php endif; ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
