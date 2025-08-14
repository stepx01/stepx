<?php
session_start();

if (!isset($_SESSION['id_cliente'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "root", "loja_tenis");
if ($conn->connect_error) die("Erro na conexão: " . $conn->connect_error);

if (empty($_SESSION['carrinho'])) {
    header("Location: carrinho.php");
    exit;
}

$idsProdutos = array_keys($_SESSION['carrinho']);
$produtosCarrinho = [];

if (count($idsProdutos) > 0) {
    $ids = implode(',', array_map('intval', $idsProdutos));
    $res = $conn->query("SELECT * FROM produto WHERE id_produto IN ($ids)");

    while ($row = $res->fetch_assoc()) {
        $produtosCarrinho[$row['id_produto']] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['forma_pagamento'])) {
    $formaPagamento = $_POST['forma_pagamento'];
    $idCliente = $_SESSION['id_cliente'];

    if ($formaPagamento === 'debito' || $formaPagamento === 'credito') {
        $num = $_POST['numero_cartao'] ?? '';
        $val = $_POST['validade_cartao'] ?? '';
        $cvv = $_POST['cvv_cartao'] ?? '';
        $cpf = $_POST['cpf_cartao'] ?? '';

        if (
            $num !== '732189948754' ||
            $val !== '08/27' ||
            $cvv !== '627' ||
            $cpf !== '123.456.789-01'
        ) {
            die("<script>alert('Dados do cartão inválidos.'); history.back();</script>");
        }
    }

    foreach ($_SESSION['carrinho'] as $idProduto => $quantidade) {
        if (isset($produtosCarrinho[$idProduto])) {
            $produto = $produtosCarrinho[$idProduto];
            $total = $produto['preco_produto'] * $quantidade;

            $stmt = $conn->prepare("INSERT INTO pedido (
                id_cliente_pedido, id_produto_pedido, quantidade_pedido,
                valor_total_pedido, forma_pagamento
            ) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiids", $idCliente, $idProduto, $quantidade, $total, $formaPagamento);
            $stmt->execute();

            $novoEstoque = $produto['estoque_produto'] - $quantidade;
            $conn->query("UPDATE produto SET estoque_produto = $novoEstoque WHERE id_produto = $idProduto");
        }
    }

    unset($_SESSION['carrinho']);

    header("Location: pedido_confirmado.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Finalizar Pedido</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="cssfinalizarpedido.css">

</head>
<body>



<div class="container">
  <div class="card">
    <h1 class="text-center mb-4">Finalizar Pedido</h1>

    <form method="post" onsubmit="return validarPagamento()">
      <div class="mb-4">
        <label class="form-label">Forma de Pagamento:</label>
        <div class="d-flex gap-4 flex-wrap">
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="forma_pagamento" id="debito" value="debito" required>
            <label class="form-check-label" for="debito">Débito</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="forma_pagamento" id="credito" value="credito">
            <label class="form-check-label" for="credito">Crédito</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="forma_pagamento" id="pix" value="pix">
            <label class="form-check-label" for="pix">PIX</label>
          </div>
        </div>
      </div>

      <div id="cartao-info" class="mb-4">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="numero_cartao" class="form-label">Número do Cartão</label>
            <input type="text" class="form-control" name="numero_cartao" id="numero_cartao" autocomplete="off" placeholder="7321 8994 8754" maxlength="12" />
          </div>
          <div class="col-md-3">
            <label for="validade_cartao" class="form-label">Validade (MM/AA)</label>
            <input type="text" class="form-control" name="validade_cartao" id="validade_cartao" placeholder="08/27" maxlength="5" autocomplete="off" />
          </div>
          <div class="col-md-3">
            <label for="cvv_cartao" class="form-label">CVV</label>
            <input type="password" class="form-control" name="cvv_cartao" id="cvv_cartao" maxlength="3" autocomplete="off" />
          </div>
          <div class="col-md-6">
            <label for="cpf_cartao" class="form-label">CPF</label>
            <input type="text" class="form-control" name="cpf_cartao" id="cpf_cartao" placeholder="000.000.000-00" maxlength="14" autocomplete="off" oninput="formatarCPF(this); mostrarNome(this.value);" />
          </div>
          <div class="col-md-6 d-flex align-items-end">
            <div id="nomeTitular">
              Nome do Titular: <span>Guilherme e Kauã</span>
            </div>
          </div>
        </div>
      </div>

      <h4 class="mt-4 mb-3">Resumo do Pedido</h4>
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th>Produto</th>
            <th class="text-center">Quantidade</th>
            <th class="text-end">Preço Unitário</th>
            <th class="text-end">Total</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $totalGeral = 0;
          foreach ($produtosCarrinho as $id => $produto):
            $qtd = $_SESSION['carrinho'][$id];
            $total = $produto['preco_produto'] * $qtd;
            $totalGeral += $total;
          ?>
          <tr>
            <td><?=htmlspecialchars($produto['nome_produto'])?></td>
            <td class="text-center"><?=intval($qtd)?></td>
            <td class="text-end">R$ <?=number_format($produto['preco_produto'], 2, ',', '.')?></td>
            <td class="text-end">R$ <?=number_format($total, 2, ',', '.')?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <h5 class="text-end mt-3">Total Geral: <strong>R$ <?=number_format($totalGeral, 2, ',', '.')?></strong></h5>

      <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
        <button type="submit" class="btn btn-confirmar btn-lg">Confirmar Pedido</button>
        <a href="carrinho.php" class="btn btn-voltar btn-lg">Voltar ao Carrinho</a>
      </div>
    </form>
  </div>
</div>



<script>
  // Mostrar ou ocultar campos do cartão conforme pagamento
  document.querySelectorAll('input[name="forma_pagamento"]').forEach(radio => {
    radio.addEventListener('change', function () {
      const cartaoDiv = document.getElementById('cartao-info');
      if (this.value === 'debito' || this.value === 'credito') {
        cartaoDiv.style.display = 'block';
      } else {
        cartaoDiv.style.display = 'none';
        limparCamposCartao();
      }
    });
  });

  function limparCamposCartao() {
    document.getElementById('numero_cartao').value = '';
    document.getElementById('validade_cartao').value = '';
    document.getElementById('cvv_cartao').value = '';
    document.getElementById('cpf_cartao').value = '';
    document.getElementById('nomeTitular').style.display = 'none';
  }

  // Formatar CPF enquanto digita: 000.000.000-00
  function formatarCPF(campo) {
    let v = campo.value.replace(/\D/g, '');
    if (v.length > 11) v = v.slice(0, 11);

    v = v.replace(/(\d{3})(\d)/, "$1.$2");
    v = v.replace(/(\d{3})(\d)/, "$1.$2");
    v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2");

    campo.value = v;
  }

  // Mostrar nome titular ao digitar CPF correto
  function mostrarNome(cpf) {
    const nome = document.getElementById('nomeTitular');
    if (cpf.trim() === '123.456.789-01') {
      nome.style.display = 'block';
    } else {
      nome.style.display = 'none';
    }
  }

  // Validação dos dados do cartão no submit
  function validarPagamento() {
    const forma = document.querySelector('input[name="forma_pagamento"]:checked').value;
    if (forma === 'debito' || forma === 'credito') {
      const num = document.getElementById('numero_cartao').value.trim();
      const val = document.getElementById('validade_cartao').value.trim();
      const cvv = document.getElementById('cvv_cartao').value.trim();
      const cpf = document.getElementById('cpf_cartao').value.trim();

      if (
        num !== '732189948754' ||
        val !== '08/27' ||
        cvv !== '627' ||
        cpf !== '123.456.789-01'
      ) {
        alert('Dados do cartão inválidos.');
        return false;
      }
    }
    return true;
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
