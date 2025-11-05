<html>
  <head>
    <title>PHP Test</title>
  </head>
  <body>
    <?php
    require_once 'conecta.php'; // Inclui o arquivo de conexão

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email_usuario = $_POST['email_usuario'];
        $senha_usuario = $_POST['senha_usuario'];

        // Prepara a query para verificar o usuário
        $sql = "SELECT * FROM usuarios WHERE email = :email_usuario";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':email_usuario', $email_usuario);
        $stmt->execute();

        // Verifica se o usuário existe
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha_usuario, $usuario['senha'])) {
            // Senha correta
            $_SESSION['usuario_id'] = $usuario['id'];
            echo "Login bem-sucedido!";
        } else {
            // Senha incorreta ou usuário não encontrado
            echo "Credenciais inválidas!";
        }
    }
    ?>

    <!-- Formulário de login -->
    <form method="POST">
        <input type="email" name="email_usuario" placeholder="E-mail" required><br>
        <input type="password" name="senha_usuario" placeholder="Senha" required><br>
        <button type="submit">Entrar</button>
    </form>
</html>