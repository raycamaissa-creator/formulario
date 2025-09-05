<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$usuario = htmlspecialchars(trim($_POST["usuario"]));
$matricula = htmlspecialchars(trim($_POST["matricula"]));
$idade = htmlspecialchars(trim($_POST["idade"]));
$curso = htmlspecialchars(trim($_POST["curso"]));

if (!empty($usuario) && !empty($matricula) && !empty($idade) && !empty($curso)) { 
    $linha = "$usuario | $matricula | $idade | $curso" . PHP_EOL;
    file_put_contents("usuarios.txt", $linha, FILE_APPEND);

    echo "<h2>Formulario enviado com sucesso!</h2>";
    echo "<p><a href='index.html'>Voltar</a></p>";
} else {
    echo "<p>Preencha todos os campos.</p>";
 }   
} else {
    echo "<p>Requisição inválida.</p>";
}
?>
