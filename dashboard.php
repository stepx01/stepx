<?php
session_start();

if (!isset($_SESSION['id_cliente'])) {
    header("Location: login.php");
    exit;
}
?>



<?php include '_menucima.php'; ?>



<?php include '_carousel.php'; ?>

<?php include '_verofertas.php'; ?>

<?php include '_destaque.php'; ?>

<?php include '_perfil.php'; ?>

<?php include '_marcasbotoes.php'; ?>


<?php include '_cartaocategoria.php'; ?>

<?php include('_fimsite.php'); ?>



