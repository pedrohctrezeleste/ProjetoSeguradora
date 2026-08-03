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
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h2>
                        Atualização de Ocorrência
                    </h2>
                </div>
                <div class="card-body">
<?php

$cod = filter_input(INPUT_POST,'cod',FILTER_SANITIZE_NUMBER_INT);
$result_ocorrencia = "SELECT * FROM ocorrencias WHERE COD=$cod";
$resultado = mysqli_query($conn,$result_ocorrencia);

?>

<form action="./oco_alt_atualiza.php" method="post">
<?php

if($row_ocorrencia = mysqli_fetch_assoc($resultado)){


?>
<div class="alert alert-success text-center">
    <strong>
        Ocorrência encontrada na base de dados!
    </strong>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">
            Código
        </label>

        <input 
            type="number"
            class="form-control"
            name="cod"
            id="cod"
            placeholder="<?php echo $row_ocorrencia['COD']; ?>">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">
            Data
        </label>

        <input 
            type="date"
            class="form-control"
            name="data"
            id="data"
            placeholder="<?php echo $row_ocorrencia['DATA']; ?>">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">
            Horário
        </label>

        <input 
            type="time"
            class="form-control"
            name="horario"
            id="horario"
            placeholder="<?php echo $row_ocorrencia['HORARIO']; ?>">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">
        Local
    </label>

    <input 
        type="text"
        class="form-control"
        name="local"
        id="local"
        placeholder="<?php echo $row_ocorrencia['LOCAL']; ?>">
</div>

<div class="mb-3">

    <label class="form-label">
        Descrição
    </label>

    <input 
        type="text"
        class="form-control"
        name="descricao"
        id="descricao"
        placeholder="<?php echo $row_ocorrencia['DESCRICAO']; ?>">
</div>

<div class="d-grid mt-4">
    <input 
        type="submit"
        name="Atualizar"
        value="Atualizar Ocorrência"
        class="btn btn-success btn-lg">
</div>

<?php
}else{
?>
<div class="alert alert-danger text-center">
    <strong>
        Ocorrência não existe na base de dados!
    </strong>
</div>

<?php
}
?>
</form>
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