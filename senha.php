<html>
  <head>
    <title>PHP Test</title>
  </head>
  <body>
    <?php
    require_once 'conecta.php'; // Inclui o arquivo de conexão

    // Verifica se o usuário está logado
    if (!isset($_SESSION['usuario_id'])) {
        die("Você precisa estar logado para alterar a senha.");
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nova_senha = password_hash($_POST['nova_senha'], PASSWORD_DEFAULT); // Criptografa a nova senha

        // Prepara a query para atualizar a senha
        $sql = "UPDATE usuarios SET senha = :nova_senha WHERE id = :usuario_id";
        $stmt = $pdo->prepare($sql);

        // Associa os parâmetros com os valores
        $stmt->bindParam(':nova_senha', $nova_senha);
        $stmt->bindParam(':usuario_id', $_SESSION['usuario_id']);

        // Executa a query
        if ($stmt->execute()) {
            echo "Senha atualizada com sucesso!";
        } else {
            echo "Erro ao atualizar a senha.";
        }
    }
    ?>

    <!-- Formulário para alterar a senha -->
    <form method="POST">
        <input type="password" name="nova_senha" placeholder="Nova Senha" required><br>
        <button type="submit">Alterar Senha</button>
    </form>
 

</html>