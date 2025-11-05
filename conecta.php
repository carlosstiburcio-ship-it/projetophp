<html>
  <head>
    <title>PHP Test</title>
  </head>
  <body>
    <?php
    session_start(); // Inicia a sessão

    // Dados de conexão com o banco
    $host = 'localhost'; // Endereço do banco
    $dbname = 'nome_do_banco'; // Nome do banco de dados
    $username = 'usuario'; // Nome do usuário
    $password = 'senha'; // Senha do banco de dados

    try {
        // Conecta ao banco de dados com PDO
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Configura para lançar exceções em caso de erro
    } catch (PDOException $e) {
        die("Erro de conexão: " . $e->getMessage());
    }
    ?>

</html>