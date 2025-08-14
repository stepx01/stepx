<?php
session_start();
$conn = new mysqli("localhost", "root", "root", "loja_tenis");
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}


$categorias = [];
$res = $conn->query("SELECT id_categoria, nome_categoria FROM categoria ORDER BY nome_categoria");
if ($res) {
    while($row = $res->fetch_assoc()) {
        $categorias[] = $row;
    }
}

$msg = "";
$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $conn->real_escape_string($_POST['nome_produto']);
    $descricao = $conn->real_escape_string($_POST['descricao_produto']);
    $preco = floatval($_POST['preco_produto']);
    $estoque = intval($_POST['estoque_produto']);
    $categoria = intval($_POST['id_categoria_produto']);
    $status = $conn->real_escape_string($_POST['status_produto']);
    $obs = $conn->real_escape_string($_POST['obs_produto']);
    
    $foto_path = "";
    if (isset($_FILES['foto_produto']) && $_FILES['foto_produto']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['foto_produto']['tmp_name'];
        $name = basename($_FILES['foto_produto']['name']);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($ext, $allowed)) {
            $erro = "Formato de imagem não permitido. Use jpg, png ou gif.";
        } else {
            $new_name = uniqid('prod_', true) . '.' . $ext;
            $upload_dir = __DIR__ . "/uploads/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $dest = $upload_dir . $new_name;
            if (move_uploaded_file($tmp_name, $dest)) {
                $foto_path = "uploads/" . $new_name;
            } else {
                $erro = "Erro ao mover arquivo de imagem.";
            }
        }
    }

    if (!$erro) {
        $sql = "INSERT INTO produto (nome_produto, descricao_produto, preco_produto, estoque_produto, foto_produto, id_categoria_produto, status_produto, obs_produto)
                VALUES ('$nome', '$descricao', $preco, $estoque, '$foto_path', $categoria, '$status', '$obs')";
        if ($conn->query($sql)) {
            $msg = "Produto cadastrado com sucesso!";
        } else {
            $erro = "Erro ao cadastrar produto: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Admin - Cadastrar Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <h1 class="mb-4">Cadastrar Produto</h1>

    <?php if ($msg): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
        <div class="mb-3">
            <label for="nome_produto" class="form-label">Nome do Produto</label>
            <input type="text" id="nome_produto" name="nome_produto" class="form-control" required />
        </div>

        <div class="mb-3">
            <label for="descricao_produto" class="form-label">Descrição</label>
            <textarea id="descricao_produto" name="descricao_produto" class="form-control" rows="3"></textarea>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="preco_produto" class="form-label">Preço (R$)</label>
                <input type="number" step="0.01" min="0" id="preco_produto" name="preco_produto" class="form-control" required />
            </div>
            <div class="col-md-4 mb-3">
                <label for="estoque_produto" class="form-label">Estoque</label>
                <input type="number" min="0" id="estoque_produto" name="estoque_produto" class="form-control" value="0" required />
            </div>
            <div class="col-md-4 mb-3">
                <label for="id_categoria_produto" class="form-label">Categoria</label>
                <select id="id_categoria_produto" name="id_categoria_produto" class="form-select" required>
                    <option value="">Selecione...</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat['id_categoria']; ?>"><?php echo htmlspecialchars($cat['nome_categoria']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="status_produto" class="form-label">Status</label>
            <select id="status_produto" name="status_produto" class="form-select" required>
                <option value="ativo" selected>Ativo</option>
                <option value="inativo">Inativo</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="obs_produto" class="form-label">Observações</label>
            <textarea id="obs_produto" name="obs_produto" class="form-control" rows="2"></textarea>
        </div>

        <div class="mb-3">
            <label for="foto_produto" class="form-label">Foto do Produto</label>
            <input type="file" id="foto_produto" name="foto_produto" accept="image/*" class="form-control" />
        </div>

        <button type="submit" class="btn btn-primary">Cadastrar Produto</button>
    </form>

    <hr class="my-5">

    <h2>Produtos Cadastrados</h2>
    <?php
    $res = $conn->query("SELECT id_produto, nome_produto, preco_produto, estoque_produto, foto_produto FROM produto ORDER BY id_produto DESC LIMIT 10");
    if ($res && $res->num_rows > 0):
    ?>
        <div class="row g-4">
            <?php while($prod = $res->fetch_assoc()): ?>
                <div class="col-12 col-md-4">
                    <div class="card shadow-sm">
                        <?php if ($prod['foto_produto'] && file_exists(__DIR__ . '/' . $prod['foto_produto'])): ?>
                            <img src="<?php echo htmlspecialchars($prod['foto_produto']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($prod['nome_produto']); ?>">
                        <?php else: ?>
                            <img src="imagens/placeholder.png" class="card-img-top" alt="Sem imagem">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($prod['nome_produto']); ?></h5>
                            <p class="card-text">R$ <?php echo number_format($prod['preco_produto'], 2, ',', '.'); ?></p>
                            <p class="card-text">Estoque: <?php echo intval($prod['estoque_produto']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>Nenhum produto cadastrado.</p>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
