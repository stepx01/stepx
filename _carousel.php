<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Carrossel Responsivo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<!-- Carrossel para DESKTOP (md e acima) -->
<div id="carouselDesktop" class="carousel slide d-none d-md-block" data-bs-ride="carousel">

  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselDesktop" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselDesktop" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#carouselDesktop" data-bs-slide-to="2"></button>
  </div>

  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="fotosbanner/1.png" alt="Imagem Desktop 1" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="fotosbanner/2.png" alt="Imagem Desktop 2" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="fotosbanner/3.png" alt="Imagem Desktop 3" class="d-block w-100">
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carouselDesktop" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselDesktop" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- Carrossel para MOBILE (abaixo de md) -->
<div id="carouselMobile" class="carousel slide d-block d-md-none" data-bs-ride="carousel">

  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselMobile" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselMobile" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#carouselMobile" data-bs-slide-to="2"></button>
  </div>

  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="bannermobile/1.png" alt="Imagem Mobile 1" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="bannermobile/2.png" alt="Imagem Mobile 2" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="bannermobile/3.png" alt="Imagem Mobile 3" class="d-block w-100">
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carouselMobile" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselMobile" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
