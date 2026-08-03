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

<title>Consulta de Veículo - Seguradora SENAC</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-light">


<div class="container py-5">


    <div class="row justify-content-center">


        <div class="col-lg-6">


            <div class="card shadow">


                <div class="card-header bg-warning text-dark text-center">

                    <h2>
                        Consulta de Veículo
                    </h2>

                </div>



                <div class="card-body">



<?php


$cod = filter_input(INPUT_POST,'cod',FILTER_SANITIZE_NUMBER_INT);

$result_automovel = "SELECT * FROM automovel WHERE COD=$cod";

$resultado = mysqli_query($conn,$result_automovel);



if($row_automovel = mysqli_fetch_assoc($resultado)){


?>


<div class="alert alert-success text-center">

    <strong>
        Automóvel encontrado na base de dados!
    </strong>

</div>



<div class="table-responsive">


<table class="table table-bordered table-striped">


<tr>

<th>CÓDIGO</th>

<td>
<?php echo $row_automovel['COD']; ?>
</td>

</tr>



<tr>

<th>PLACA</th>

<td>
<?php echo $row_automovel['PLACA']; ?>
</td>

</tr>



<tr>

<th>FABRICANTE</th>

<td>
<?php echo $row_automovel['FABRICANTE']; ?>
</td>

</tr>



<tr>

<th>RENAVAN</th>

<td>
<?php echo $row_automovel['RENAVAN']; ?>
</td>

</tr>



<tr>

<th>ANO</th>

<td>
<?php echo $row_automovel['ANO']; ?>
</td>

</tr>



<tr>

<th>MODELO</th>

<td>
<?php echo $row_automovel['MODELO']; ?>
</td>

</tr>


</table>


</div>



<?php


}else{


?>


<div class="alert alert-danger text-center">

    <strong>
        Automóvel não existe!
    </strong>

</div>


<?php


}


?>



                </div>



                <div class="card-footer text-center">


                    <a href="./automovel.html" class="btn btn-secondary">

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