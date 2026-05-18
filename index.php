<?php

$pdo = new PDO("mysql:host=localhost;dbname=actividade", "root", "");

$sql = "SELECT * FROM usuarios";

$stmt = $pdo->query($sql);

while($dados = $stmt->fetch(PDO::FETCH_ASSOC)) {

    echo $dados['nome'] . "<br>";

}
?>