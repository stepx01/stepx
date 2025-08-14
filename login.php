<?php
session_start();

$erro_login = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $conn = new mysqli("localhost", "root", "root", "loja_tenis");

     if ($conn->connect_error) {
          die("Erro de conexão: " . $conn->connect_error);
     }

     $email = $conn->real_escape_string($_POST['email_cliente']);
     $senha = $_POST['senha_cliente'];

     $sql = "SELECT * FROM cliente WHERE email_cliente = '$email' AND status_cliente = 'ativo' LIMIT 1";
     $result = $conn->query($sql);

     if ($result->num_rows === 1) {
          $cliente = $result->fetch_assoc();

          if (password_verify($senha, $cliente['senha_cliente']) || $senha === $cliente['senha_cliente']) {
                $_SESSION['id_cliente'] = $cliente['id_cliente'];
                $_SESSION['nome_cliente'] = $cliente['nome_cliente'];
                header("Location: dashboard.php");
                exit;
          } else {
                $erro_login = "Senha incorreta.";
          }
     } else {
          $erro_login = "Usuário não encontrado ou inativo.";
     }

     $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
     <meta charset="UTF-8">
     <title>Login de Cliente</title>
     <link rel="stylesheet" href="estilolog.css">
</head>
<body>
     
     <div class="login-container">
          <h2>Login do Cliente</h2>
          <?php if (!empty($erro_login)): ?>
                <div class="erro-login" style="color: red; margin-bottom: 10px;">
                     <?php echo htmlspecialchars($erro_login); ?>
                </div>
          <?php endif; ?>
          <form method="post" action="login.php" autocomplete="on">
                <label for="email_cliente">Email</label>
                <input type="email" id="email_cliente" name="email_cliente" placeholder="seu@email.com" required autocomplete="username">
                <label for="senha_cliente">Senha</label>
                <input type="password" id="senha_cliente" name="senha_cliente" placeholder="Digite sua senha" required autocomplete="current-password">
                <button type="submit">Entrar</button>
          </form>
          <p>Não tem conta? <a href="cadastro.php">Cadastre-se aqui</a></p>
     </div>
</body>
</html>
