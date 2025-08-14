<?php
$dsn = 'mysql:host=localhost;dbname=loja_tenis;charset=utf8';
$usuario = 'root';
$senha = 'root';

try {
    $pdo = new PDO($dsn, $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

$termo = isset($_GET['term']) ? trim($_GET['term']) : '';
$termo = htmlspecialchars($termo, ENT_QUOTES, 'UTF-8');


$mapaCategorias = [
    1 => 'nike.php',
    2 => 'adidas.php',
    3 => 'puma.php',
   
];

if ($termo !== '') {
    $sql = "SELECT id_produto, nome_produto, preco_produto, id_categoria_produto FROM produto 
            WHERE nome_produto LIKE :termo AND status_produto = 'ativo' 
            LIMIT 10";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':termo', '%' . $termo . '%');
    $stmt->execute();
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $produtos = [];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<title>Resultados da Busca</title>
<link rel="stylesheet" href="estilobuscar.css">

</head>
<body>

<?php if ($termo === ''): ?>
    <div class="sem-resultados">Digite algo para buscar.</div>
<?php elseif (count($produtos) === 0): ?>
    <div class="sem-resultados">Nenhum produto encontrado.</div>
<?php else: ?>
    <?php foreach ($produtos as $produto): 
        $categoriaId = $produto['id_categoria_produto'];
        $paginaMarca = isset($mapaCategorias[$categoriaId]) ? $mapaCategorias[$categoriaId] : 'produto.php';
    ?>
        <a href="<?=htmlspecialchars($paginaMarca)?>?produto=<?=intval($produto['id_produto'])?>" class="resultado-link" target="_self">
            <span class="nome-produto"><?=htmlspecialchars($produto['nome_produto'])?></span>
            <span class="preco-produto">R$ <?=number_format($produto['preco_produto'], 2, ',', '.')?></span>
        </a>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
