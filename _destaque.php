<?php
$conn = new mysqli("localhost", "root", "root", "loja_tenis");
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$sql = "
    SELECT 
        p.id_produto, 
        p.nome_produto, 
        p.preco_produto, 
        p.foto_produto,
        c.nome_categoria AS marca
    FROM produto p
    JOIN categoria c ON p.id_categoria_produto = c.id_categoria
    WHERE p.status_produto = 'ativo'
";
$result = $conn->query($sql);

$produtos = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $produtos[] = $row;
    }
}
?>

<!-- Estilos e Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<style>
    .card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }

    .card-hover:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
        z-index: 10;
    }

    .card-link {
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }

    .card-img-top {
        width: 100%;
        height: auto; /* Mantém resolução original */
        object-fit: contain;
    }
</style>

<!-- Conteúdo -->
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Produtos em Destaque</h2>

        <?php if (count($produtos) > 4): ?>
            <div class="btn-group" role="group">
                <button class="btn btn-outline-primary btn-sm" type="button" data-bs-target="#carouselProdutos" data-bs-slide="prev">
                    ‹
                </button>
                <button class="btn btn-outline-primary btn-sm" type="button" data-bs-target="#carouselProdutos" data-bs-slide="next">
                    ›
                </button>
            </div>
        <?php endif; ?>
    </div>

    <?php if (count($produtos) > 0): ?>
        <div id="carouselProdutos" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php
                $chunks = array_chunk($produtos, 4);
                foreach ($chunks as $index => $grupo):
                ?>
                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-4 g-4">
                            <?php foreach ($grupo as $produto): 
                                $foto_path = $produto['foto_produto'] ? 'admin/' . $produto['foto_produto'] : 'imagens/placeholder.png';
                                if (!file_exists(__DIR__ . '/' . $foto_path)) {
                                    $foto_path = 'imagens/placeholder.png';
                                }

                                // Convertendo marca para nome do arquivo
                                $marca = strtolower(str_replace(' ', '', $produto['marca']));
                                $urlProduto = "{$marca}.php?produto={$produto['id_produto']}";
                            ?>
                                <div class="col">
                                    <a href="<?php echo $urlProduto; ?>" class="card-link">
                                        <div class="card h-100 border-0 shadow-sm card-hover">
                                            <img src="<?php echo htmlspecialchars($foto_path); ?>" class="card-img-top img-fluid" alt="<?php echo htmlspecialchars($produto['nome_produto']); ?>">
                                            <div class="card-body text-center">
                                                <h5 class="card-title mb-2"><?php echo htmlspecialchars($produto['nome_produto']); ?></h5>
                                                <p class="text-primary fw-bold fs-5">R$ <?php echo number_format($produto['preco_produto'], 2, ',', '.'); ?></p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <p class="text-center">Nenhum produto em destaque no momento.</p>
    <?php endif; ?>
</div>

<!-- Scripts Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
