<?php
// 1. Configurações de acesso
$host = 'localhost';      
$db   = 'meu_projeto';    
$user = 'root';           
$pass = '';               

// 2. Data Source Name (DSN) - O "endereço" da conexão
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    // 3. Criando a instância do PDO
    $pdo = new PDO($dsn, $user, $pass);

    // 4. Configurando o modo de erro para EXCEPTION
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conectado com sucesso!";

} catch (PDOException $e) {
    // 5. Tratamento em caso de falha
    echo "Erro na conexão: " . $e->getMessage();
}
?>