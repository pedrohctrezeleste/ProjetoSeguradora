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
<title>Consulta de Ocorrência - Seguradora SENAC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow">

                <div class="card-header bg-warning text-dark text-center">

                    <h2>
                        Consulta de Ocorrência
                    </h2>

                </div>

                <div class="card-body text-center">

<?php

$cod = filter_input(INPUT_POST,'cod',FILTER_SANITIZE_NUMBER_INT);

$result_ocorrencia = "SELECT * FROM ocorrencias WHERE COD=$cod";

$resultado = mysqli_query($conn,$result_ocorrencia);

if($row_ocorrencia = mysqli_fetch_assoc($resultado)){

?>

<div class="alert alert-success">

    <strong>
        Ocorrência encontrada na base de dados!
    </strong>

</div>

<div class="table-responsive">

<table class="table table-bordered table-striped">

<tr>
<th class="table-warning">
CÓDIGO
</th>
<td>
<?php echo $row_ocorrencia['COD']; ?>
</td>
</tr>

<tr>
<th class="table-warning">
DATA
</th>
<td>
<?php echo $row_ocorrencia['DATA']; ?>
</td>
</tr>

<tr>
<th class="table-warning">
HORÁRIO
</th>
<td>
<?php echo $row_ocorrencia['HORARIO']; ?>
</td>
</tr>

<tr>
<th class="table-warning">
LOCAL
</th>
<td>
<?php echo $row_ocorrencia['LOCAL']; ?>
</td>
</tr>

<tr>
<th class="table-warning">
DESCRIÇÃO
</th>
<td>
<?php echo $row_ocorrencia['DESCRICAO']; ?>
</td>
</tr>

</table>

</div>

<td>
<?php
if (!empty($row_ocorrencia['IMAGEM'])) {
    echo "<img src='../upload/".$row_ocorrencia['IMAGEM']."' width='120'>";
} else {
    echo "Sem imagem";
}
?>
</td>

<?php

}else{

?>

<div class="alert alert-danger">

<strong>
Ocorrência não existe na base de dados!
</strong>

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
