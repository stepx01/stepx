<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inicio- stepx</title>
    <link rel="stylesheet" href="estilohome.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="estilo1.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="estilomenucimaofc.css">
    

</head>
<body>

    
<nav class="navbar navbar-expand-lg  navbar-dark cor ">
  <div class="container-fluid">

   
    <a class="navbar-brand" href="dashboard.php" style="font-weight: bold; font-size: 1.5rem;">STEPX</a>

    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    
    <div class="collapse navbar-collapse justify-content-between" id="navbarContent">

      
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="homens.php">Homem</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="mulheres.php">Mulher</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="infantil.php">Infantil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Categoria</a>
        </li>
      </ul>

      

      <!-- Pesquisa + ícones à direita -->
      <div class="d-flex align-items-center gap-3">

      

        
         <?php include('_iconepesquisa.php'); ?>

      
        <a href="#" class="text-white fs-5" data-bs-toggle="modal" data-bs-target="#perfilModal">
        <i class="bi bi-person-circle"></i>
        </a>


               <a href="carrinho.php" class="text-white fs-5">
          <i class="bi bi-cart3"></i>
        </a>



      </div> 
    </div>
  </div>
</nav>
