<?php
session_start();
$conn = new mysqli("localhost", "root", "root", "loja_tenis");
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$msg = "";
$erro = "";
$produto = null;
$categorias = [];

// Buscar categorias para select
$resCat = $conn->query("SELECT id_categoria, nome_categoria FROM categoria ORDER BY nome_categoria");
if ($resCat) {
    while ($row = $resCat->fetch_assoc()) {
        $categorias[] = $row;
    }
}

// Se recebeu o ID na query string para buscar produto
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM produto WHERE id_produto = $id");
    if ($res && $res->num_rows > 0) {
        $produto = $res->fetch_assoc();
    } else {
        $erro = "Produto não encontrado.";
    }
}

// Se formulário submetido para atualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id_produto']);
    $nome = $conn->real_escape_string($_POST['nome_produto']);
    $descricao = $conn->real_escape_string($_POST['descricao_produto']);
    $preco = floatval($_POST['preco_produto']);
    $estoque = intval($_POST['estoque_produto']);
    $categoria = intval($_POST['id_categoria_produto']);
    $status = $conn->real_escape_string($_POST['status_produto']);
    $obs = $conn->real_escape_string($_POST['obs_produto']);

    // Buscar o produto atual para foto antiga
    $res = $conn->query("SELECT foto_produto FROM produto WHERE id_produto = $id");
    if ($res && $res->num_rows > 0) {
        $produtoAtual = $res->fetch_assoc();
    } else {
        $erro = "Produto não encontrado para atualizar.";
    }

    // Tratar upload da nova foto
    $foto_path = $produtoAtual['foto_produto']; // mantém a foto atual se não enviar nova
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
                // Apagar foto antiga se existir
                if ($foto_path && file_exists(__DIR__ . '/' . $foto_path)) {
                    unlink(__DIR__ . '/' . $foto_path);
                }
                $foto_path = "uploads/" . $new_name;
            } else {
                $erro = "Erro ao mover arquivo de imagem.";
            }
        }
    }

    if (!$erro) {
        $sql = "UPDATE produto SET 
                    nome_produto = '$nome',
                    descricao_produto = '$descricao',
                    preco_produto = $preco,
                    estoque_produto = $estoque,
                    foto_produto = '$foto_path',
                    id_categoria_produto = $categoria,
                    status_produto = '$status',
                    obs_produto = '$obs'
                WHERE id_produto = $id";
        if ($conn->query($sql)) {
            $msg = "Produto atualizado com sucesso!";
            // Recarregar dados atualizados
            $res = $conn->query("SELECT * FROM produto WHERE id_produto = $id");
            $produto = $res->fetch_assoc();
        } else {
            $erro = "Erro ao atualizar produto: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Editar Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container my-5">
    <h1 class="mb-4">Editar Produto</h1>

    <?php if ($msg): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <?php if (!$produto): ?>
        <form method="get" class="mb-4">
            <div class="mb-3">
                <label for="id" class="form-label">Digite o ID do produto para editar</label>
                <input type="number" id="id" name="id" class="form-control" min="1" required />
            </div>
            <button type="submit" class="btn btn-primary">Buscar Produto</button>
        </form>
    <?php else: ?>
        <form method="post" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
            <input type="hidden" name="id_produto" value="<?php echo intval($produto['id_produto']); ?>" />

            <div class="mb-3">
                <label for="nome_produto" class="form-label">Nome do Produto</label>
                <input type="text" id="nome_produto" name="nome_produto" class="form-control" required value="<?php echo htmlspecialchars($produto['nome_produto']); ?>" />
            </div>

            <div class="mb-3">
                <label for="descricao_produto" class="form-label">Descrição</label>
                <textarea id="descricao_produto" name="descricao_produto" class="form-control" rows="3"><?php echo htmlspecialchars($produto['descricao_produto']); ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="preco_produto" class="form-label">Preço (R$)</label>
                    <input type="number" step="0.01" min="0" id="preco_produto" name="preco_produto" class="form-control" required value="<?php echo htmlspecialchars($produto['preco_produto']); ?>" />
                </div>
                <div class="col-md-4 mb-3">
                    <label for="estoque_produto" class="form-label">Estoque</label>
                    <input type="number" min="0" id="estoque_produto" name="estoque_produto" class="form-control" value="<?php echo intval($produto['estoque_produto']); ?>" required />
                </div>
                <div class="col-md-4 mb-3">
                    <label for="id_categoria_produto" class="form-label">Categoria</label>
                    <select id="id_categoria_produto" name="id_categoria_produto" class="form-select" required>
                        <option value="">Selecione...</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo $cat['id_categoria']; ?>" <?php echo ($produto['id_categoria_produto'] == $cat['id_categoria']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nome_categoria']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="status_produto" class="form-label">Status</label>
                <select id="status_produto" name="status_produto" class="form-select" required>
                    <option value="ativo" <?php echo ($produto['status_produto'] == 'ativo') ? 'selected' : ''; ?>>Ativo</option>
                    <option value="inativo" <?php echo ($produto['status_produto'] == 'inativo') ? 'selected' : ''; ?>>Inativo</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="obs_produto" class="form-label">Observações</label>
                <textarea id="obs_produto" name="obs_produto" class="form-control" rows="2"><?php echo htmlspecialchars($produto['obs_produto']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Atual</label><br>
                <?php if ($produto['foto_produto'] && file_exists(__DIR__ . '/' . $produto['foto_produto'])): ?>
                    <img src="<?php echo htmlspecialchars($produto['foto_produto']); ?>" alt="Foto do produto" style="max-width: 150px; height: auto; border-radius: 4px; box-shadow: 0 0 6px rgba(0,0,0,0.1);" />
                <?php else: ?>
                    <p>Sem imagem</p>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="foto_produto" class="form-label">Alterar Foto (opcional)</label>
                <input type="file" id="foto_produto" name="foto_produto" accept="image/*" class="form-control" />
            </div>

            <button type="submit" class="btn btn-success">Atualizar Produto</button>
            <a href="admin.php" class="btn btn-secondary ms-2">Voltar</a>
        </form>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
