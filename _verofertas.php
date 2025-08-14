<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Promo Cards Responsivos</title>
  
  <!-- Bootstrap CSS (opcional, mas recomendado se quiser usar utilitários extras) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    .promo-card {
      display: flex;
      align-items: center;
      gap: 1.5rem;
      text-decoration: none;
      border-radius: 1rem;
      padding: 1.5rem 2rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.25);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      width: 100%;
      max-width: 400px;
      color: inherit;
    }

    .promo-card:hover,
    .promo-card:focus {
      transform: translateY(-6px);
      box-shadow: 0 12px 24px rgba(0,0,0,0.4);
      outline: none;
    }

    .promo-icon {
      width: 56px;
      height: 56px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    @media (max-width: 768px) {
      .promo-card {
        flex-direction: column;
        text-align: center;
        max-width: 100%;
      }

      .promo-icon {
        margin-bottom: 1rem;
      }
    }
  </style>
</head>
<body>

  <div class="container mt-5 px-3">
    <div class="d-flex flex-wrap justify-content-center gap-4">

      <!-- Masculino -->
      <a href="homens.php" class="promo-card bg-danger text-white" aria-label="Confira produtos masculinos">
        <div class="promo-icon bg-white text-danger">
          <i class="bi bi-person-fill fs-2"></i>
        </div>
        <div class="text">
          <h5 class="fw-bold mb-1">MASCULINO</h5>
          <p class="mb-0">Produtos exclusivos para homens</p>
        </div>
      </a>

      <!-- Feminino -->
      <a href="mulheres.php" class="promo-card bg-danger text-white" aria-label="Confira produtos femininos">
        <div class="promo-icon bg-white text-danger">
          <i class="bi bi-person-fill fs-2"></i>
        </div>
        <div class="text">
          <h5 class="fw-bold mb-1">FEMININO</h5>
          <p class="mb-0">Produtos exclusivos para mulheres</p>
        </div>
      </a>

      <!-- Infantil -->
      <a href="infantil.php" class="promo-card bg-danger text-white" aria-label="Confira produtos infantis">
        <div class="promo-icon bg-white text-danger">
          <i class="bi bi-emoji-smile-fill fs-2"></i>
        </div>
        <div class="text">
          <h5 class="fw-bold mb-1">INFANTIL</h5>
          <p class="mb-0">Produtos para as crianças</p>
        </div>
      </a>

    </div>
  </div>

</body>
</html>
