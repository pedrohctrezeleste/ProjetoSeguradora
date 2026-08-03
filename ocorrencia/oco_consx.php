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
<title>Consulta Todas as Ocorrências - Seguradora SENAC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark text-center">
                    <h2>
                        Todas as Ocorrências Cadastradas
                    </h2>
                </div>
                <div class="card-body">
<?php
    $result_ocorrencia = "SELECT * FROM ocorrencias";
    $resultado = mysqli_query($conn,$result_ocorrencia);
?>
<div class="table-responsive">
<table class="table table-bordered table-striped table-hover">
<thead class="table-warning">

<tr>
    <th>
    CÓDIGO
    </th>
    <th>
    DATA
    </th>
    <th>
    HORÁRIO
    </th>
    <th>
    LOCAL
    </th>
    <th>
    DESCRIÇÃO
    </th>
    <th>
    IMAGEM
    </th>
</tr>

</thead>

<tbody>

<?php while($row_ocorrencia = mysqli_fetch_assoc($resultado)) { ?>

<tr>

    <td>
    <?php echo $row_ocorrencia['COD']; ?>
    </td>

    <td>
    <?php echo $row_ocorrencia['DATA']; ?>
    </td>

    <td>
    <?php echo $row_ocorrencia['HORARIO']; ?>
    </td>

    <td>
    <?php echo $row_ocorrencia['LOCAL']; ?>
    </td>

    <td>
    <?php echo $row_ocorrencia['DESCRICAO']; ?>
    </td>

    <td>
<?php
if (!empty($row_ocorrencia['IMAGEM'])) {
    echo "<img src='../upload/".$row_ocorrencia['IMAGEM']."' width='120'>";
} else {
    echo "Sem imagem";
}
?>
</td>
</tr>

<?php } ?>
</tbody>
</table>
</div>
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