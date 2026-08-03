<?php

session_start();
include_once("../conexao.php");

//dados do cliente

//$cod = $_POST['cod'];
$nome = $_POST['nome'];
$rg = $_POST['rg'];
$cpf = $_POST['cpf'];
$telefone = $_POST['telefone'];

//dados do endereco

$cep = $_POST['cep'];
$logradouro = $_POST['logradouro'];
$bairro = $_POST['bairro'];
$localidade = $_POST['localidade'];
$uf = $_POST['uf'];

$sql = " INSERT into cliente2(nome,rg,cpf,telefone,cep,logradouro,bairro,localidade,uf) 
values('$nome','$rg','$cpf','$telefone','$cep','$logradouro','$bairro','$localidade','$uf')";

$resultado_cliente = mysqli_query($conn,$sql);

    if($conn->affected_rows == 1){
         $_SESSION['msg']="Usuário cadastrado com sucesso!!! ";

    }else{
         $_SESSION['msg']="Usuário não cadastrado!!! ";
    
    };

    header("location:cliente.html");
    exit();

?>


