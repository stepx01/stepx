<?php
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $conn = new mysqli("localhost", "root", "root", "loja_tenis");

    if ($conn->connect_error) {
        $mensagem = "Erro de conexão: " . $conn->connect_error;
    } else {
        $nome = $conn->real_escape_string($_POST['nome_cliente']);
        $email = $conn->real_escape_string($_POST['email_cliente']);
        $senha = $conn->real_escape_string($_POST['senha_cliente']);
        $telefone = $conn->real_escape_string($_POST['telefone_cliente']);
        $endereco = $conn->real_escape_string($_POST['endereco_cliente']);
        $obs = $conn->real_escape_string($_POST['obs_cliente']);
        $status = 'ativo';

        $check = $conn->query("SELECT id_cliente FROM cliente WHERE email_cliente = '$email'");
        if ($check->num_rows > 0) {
            $mensagem = "Email já cadastrado.";
        } else {
            $sql = "INSERT INTO cliente (nome_cliente, email_cliente, senha_cliente, telefone_cliente, endereco_cliente, status_cliente, obs_cliente)
                    VALUES ('$nome', '$email', '$senha', '$telefone', '$endereco', '$status', '$obs')";

            if ($conn->query($sql) === TRUE) {
                $mensagem = "Cadastro realizado com sucesso!";
            } else {
                $mensagem = "Erro: " . $conn->error;
            }
        }
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Cliente</title>
    <link rel="stylesheet" href="estilocad.css">
</head>
<body>
    <div class="cadastro-container">
        <h2>Cadastro de Cliente</h2>
        <?php if (!empty($mensagem)): ?>
            <div class="mensagem"><?php echo $mensagem; ?></div>
        <?php endif; ?>
        <form method="post" action="cadastro.php" autocomplete="off">
            <label for="nome_cliente">Nome:</label>
            <input type="text" name="nome_cliente" id="nome_cliente" required maxlength="80" placeholder="Seu nome completo">

            <label for="email_cliente">Email:</label>
            <input type="email" name="email_cliente" id="email_cliente" required maxlength="80" placeholder="seu@email.com">

            <label for="senha_cliente">Senha:</label>
            <input type="password" name="senha_cliente" id="senha_cliente" required minlength="6" maxlength="32" placeholder="Crie uma senha">

            <label for="telefone_cliente">Telefone:</label>
            <input type="text" name="telefone_cliente" id="telefone_cliente" maxlength="20" placeholder="(XX) XXXXX-XXXX">

            <label for="endereco_cliente">Endereço:</label>
            <input type="text" name="endereco_cliente" id="endereco_cliente" required maxlength="120" placeholder="Rua, número, bairro, cidade">

            <label for="obs_cliente">Observações:</label>
            <input type="text" name="obs_cliente" id="obs_cliente" maxlength="120" placeholder="Observações (opcional)">

            <button type="submit">Cadastrar</button>
        </form>
        <div class="login-link">
            <p>Já tem conta? <a href="login.php">Ir para login</a></p>
        </div>
    </div>
</body>
</html>
