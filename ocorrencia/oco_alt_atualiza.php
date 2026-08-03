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
<title>Atualização de Ocorrência - Seguradora SENAC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h2>
                        Atualização de Ocorrência
                    </h2>
                </div>
                <div class="card-body text-center">

<?php

$cod = $_POST['cod'];
$data = $_POST['data'];
$horario = $_POST['horario'];
$local = $_POST['local'];
$descricao = $_POST['descricao'];

$result_ocorrencia = "UPDATE ocorrencias SET data='$data',horario='$horario',local='$local',descricao='$descricao' where cod=$cod";
$resultado = mysqli_query($conn,$result_ocorrencia);

if(mysqli_affected_rows($conn)){
?>
<div class="alert alert-success">
    <h4>
        ✅ Ocorrência alterada com sucesso!!!
    </h4>
</div>
<?php
}else{
?>
<div class="alert alert-danger">
    <h4>
        ❌ Erro na alteração de ocorrência!
    </h4>
</div>
<?php
}
?>
                </div>
                <div class="card-footer text-center">
                    <a href="./ocorrencia.html" class="btn btn-secondary">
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