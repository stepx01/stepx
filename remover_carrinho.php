<?php
session_start();

if (!isset($_SESSION['id_cliente'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_produto'])) {
    $idProduto = intval($_POST['id_produto']);

    // Se o produto estiver no carrinho, remova-o
    if (isset($_SESSION['carrinho'][$idProduto])) {
        unset($_SESSION['carrinho'][$idProduto]);
    }
}

// Redireciona de volta para a página do carrinho
header("Location: carrinho.php");
exit;
?>
