<?php
$conn = new PDO(
    "mysql:host=localhost;dbname=actividade",
    "root",
    ""
);


$sql = $conn->prepare("SELECT * FROM usuarios WHERE nome = :nome");
$sql->execute(['nome' => 'Carlos']);

$sql = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$sql->execute([1]);


$resultado = $sql->fetchAll(PDO::FETCH_ASSOC);

foreach ($resultado as $usuario) {
    echo "Nome: " . $usuario['nome'] . PHP_EOL;
    echo "Email: " . $usuario['email'] . PHP_EOL;
    echo "Idade: " . $usuario['idade'] . PHP_EOL;
    echo "-------------------" . PHP_EOL;
}
?>