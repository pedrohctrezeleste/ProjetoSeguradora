<?php

session_start();
include_once("../conexao.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Seguradora-Senac</title>
</head>
<body>
    
<center><h1> Seguradora SENAC </h1> <br>
<h3>Consulta por código de cliente</h3>
<br><hr><br>

<?php

    $cod = filter_input(INPUT_POST,'cod',FILTER_SANITIZE_NUMBER_INT);
    $result_cliente = "SELECT * FROM cliente2 WHERE COD=$cod";
    $resultado = mysqli_query($conn,$result_cliente);

if($row_cliente = mysqli_fetch_assoc($resultado)){

    echo "<table>";
    echo "<tr><td><b>CÓDIGO</b></td><td>: " . $row_cliente['COD'] . "</td></tr>";
    echo "<tr><td><b>NOME</b></td><td>: " . $row_cliente['NOME'] . "</td></tr>";
    echo "<tr><td><b>RG</b></td><td>: " . $row_cliente['RG'] . "</td></tr>";
    echo "<tr><td><b>CPF</b></td><td>: " . $row_cliente['CPF'] . "</td></tr>";
    echo "<tr><td><b>TELEFONE</b></td><td>: " . $row_cliente['TELEFONE'] . "</td></tr>";
    echo "</table><br>";
}else{

    echo"Cliente não existe!";

}

?>

<br><hr>

<a href="./cliente.html"><img src="../img/casa.png" alt="" width="3%" height="3%">

</center>
</body>
</html>