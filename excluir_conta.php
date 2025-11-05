<html>
  <head>
    <title>PHP Test</title>
  </head>
  <body>
    <?php
    require_once 'conecta.php'; // Inclui o arquivo de conexão

    // Verifica se o usuário está logado
    if (!isset($_SESSION['usuario_id'])) {
        die("Você precisa estar logado para excluir sua conta.");
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Prepara a query para excluir a conta do usuário
        $sql = "DELETE FROM usuarios WHERE id = :usuario_id";
        $stmt = $pdo->prepare($sql);

        // Associa o parâmetro com o valor
        $stmt->bindParam(':usuario_id', $_SESSION['usuario_id']);

        // Executa a query
        if ($stmt->execute()) {
            echo "Conta excluída com sucesso!";
            session_destroy(); // Destroi a sessão
            header("Location: index.php"); // Redireciona para a página de login
        } else {
            echo "Erro ao excluir a conta.";
        }
    }
    ?>

    <!-- Formulário para excluir conta -->
    <form method="POST">
        <button type="submit">Excluir Conta</button>
    </form>

</html>