<?php
$usuarios = file("usuarios.txt"); //Lê o arquivo como array de linhas 

echo "<h2>Lista de Usuários</h2>";

if (count($usuarios) > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Usuario</th><th>Matricula</th><th>Idade</th><th>Curso</th></tr>";

    foreach ($usuarios as $linha) {
       $dados = explode("|", trim($linha));

       echo "<tr>";
       foreach ($dados as $dado) {
          echo "<td>" . htmlspecialchars(trim($dado)) . "</td>";
       }
       echo "</tr>";
   }

echo "</table>";
 } else {
    echo "<p>Nenhum usuario cadastrado.</p>";
}
?>
