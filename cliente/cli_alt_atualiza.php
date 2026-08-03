<?php
session_start();
include_once("../conexao.php");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguradora SENAC - Atualização de Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h2>Atualização de Cliente</h2>
                </div>
                <div class="card-body text-center">
<?php

$cod = $_POST['cod'];
$nome = $_POST['nome'];
$rg = $_POST['rg'];
$cpf = $_POST['cpf'];
$telefone = $_POST['telefone'];
$cep = $_POST['cep'];
$logradouro = $_POST['logradouro'];
$bairro = $_POST['bairro'];
$localidade = $_POST['localidade'];
$uf = $_POST['uf'];

$result_cliente = "UPDATE cliente2 SET
nome='$nome',rg='$rg',cpf='$cpf',telefone='$telefone',cep='$cep',logradouro='$logradouro',bairro='$bairro',localidade='$localidade',uf='$uf' 
where cod=$cod";
$resultado = mysqli_query($conn,$result_cliente);

if(mysqli_affected_rows($conn)){
?>
                    <div class="alert alert-success">
                        <h4 class="alert-heading">Sucesso!</h4>
                        <p>Os dados do cliente foram alterados com sucesso.</p>
                    </div>
<?php
}else{
?>
                    <div class="alert alert-danger">
                        <h4 class="alert-heading">Erro!</h4>
                        <p>Não foi possível alterar os dados do cliente.</p>
                    </div>

<?php
}
?>
                </div>
                <div class="card-footer text-center">
                    <a href="./cliente.html" class="btn btn-secondary">
                        🏠 Voltar ao Menu
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>