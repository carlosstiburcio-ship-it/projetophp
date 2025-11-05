<html>
  <head>
    <title>PHP Test</title>
  </head>
  <body>
    <?php
    require_once 'conecta.php'; // Inclui o arquivo de conexão

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email_usuario = $_POST['email_usuario'];
        $senha_usuario = password_hash($_POST['senha_usuario'], PASSWORD_DEFAULT); // Criptografa a senha

        // Prepara a query para inserção
        $sql = "INSERT INTO usuarios (email, senha) VALUES (:email_usuario, :senha_usuario)";
        $stmt = $pdo->prepare($sql);

        // Associa os parâmetros com os valores
        $stmt->bindParam(':email_usuario', $email_usuario);
        $stmt->bindParam(':senha_usuario', $senha_usuario);

        // Executa a query
        if ($stmt->execute()) {
            echo "Usuário cadastrado com sucesso!";
        } else {
            echo "Erro ao cadastrar usuário.";
        }
    }
    ?>
    <!-- Formulário para cadastro -->
    <form method="POST">
        <input type="email" name="email_usuario" placeholder="E-mail" required><br>
        <input type="password" name="senha_usuario" placeholder="Senha" required><br>
        <button type="submit">Cadastrar</button>
    </form>


</html>