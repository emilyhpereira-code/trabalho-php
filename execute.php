<?php

// conexão com o banco
$conn = new PDO(
    "mysql:host=localhost;dbname=teste",
    "root",
    ""
);

// comando SQL
$sql = "INSERT INTO usuarios(nome, email) VALUES(?, ?)";

// prepara a consulta
$stmt = $conn->prepare($sql);

// envia os dados
$stmt->execute(["Ana", "ana@gmail.com"]);

// mensagem
echo "Usuário cadastrado com sucesso!";

?>