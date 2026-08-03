<?php

session_start();
include_once("../conexao.php");

$placa = filter_input(INPUT_POST,'placa',FILTER_SANITIZE_STRING);
$fabricante = filter_input(INPUT_POST,'fabricante',FILTER_SANITIZE_STRING);
$renavan = filter_input(INPUT_POST,'renavan',FILTER_SANITIZE_STRING);
$ano = filter_input(INPUT_POST,'ano',FILTER_SANITIZE_NUMBER_INT);
$modelo = filter_input(INPUT_POST,'modelo',FILTER_SANITIZE_STRING);

$result_automovel = " INSERT into automovel(placa,fabricante,renavan,ano,modelo) values('$placa','$fabricante','$renavan','$ano','$modelo')";

$resultado_automovel = mysqli_query($conn, $result_automovel);

    if($conn->affected_rows == 1){
         $_SESSION['msg']="Veículo cadastrado com sucesso!!! ";

    }else{
         $_SESSION['msg']="Veículo não cadastrado!!! ";
    
    };

    header("location:automovel.html");
    exit();
    
?>