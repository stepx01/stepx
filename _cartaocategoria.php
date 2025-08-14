<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cartões com Efeito Hover</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="estilocartao.css">
</head>
<body>

<div class="container py-5">
  <div class="row row-cols-1 row-cols-md-3 g-4">

    <!-- Cartão Infantil -->
    <div class="col">
      <a href="infantil.php" style="text-decoration: none; color: inherit;">
        <div class="card h-100 card-hover">
          <img src="fotocartao/1.png" class="card-img-top img-fluid" alt="Imagem 1">
          <div class="card-body">
            <h5 class="card-title">Infantil</h5>
            <p class="card-text">Conforto e diversão para os pequenos com nossos tênis infantis coloridos e seguros.</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Cartão Homens -->
    <div class="col">
      <a href="homens.php" style="text-decoration: none; color: inherit;">
        <div class="card h-100 card-hover">
          <img src="fotocartao/2.png" class="card-img-top img-fluid" alt="Imagem 2">
          <div class="card-body">
            <h5 class="card-title">Homens</h5>
            <p class="card-text">Tênis masculinos com estilo, conforto e versatilidade para o dia a dia.</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Cartão Mulheres -->
    <div class="col">
      <a href="mulheres.php" style="text-decoration: none; color: inherit;">
        <div class="card h-100 card-hover">
          <img src="fotocartao/3.png" class="card-img-top img-fluid" alt="Imagem 3">
          <div class="card-body">
            <h5 class="card-title">Mulheres</h5>
            <p class="card-text">Modelos femininos modernos e confortáveis para combinar com qualquer look.</p>
          </div>
        </div>
      </a>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
