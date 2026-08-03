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

<title>Atualização de Veículo - Seguradora SENAC</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-light">


<div class="container py-5">


    <div class="row justify-content-center">


        <div class="col-lg-8">


            <div class="card shadow">


                <div class="card-header bg-success text-white text-center">

                    <h2>
                        Atualização de Veículo
                    </h2>

                </div>



                <div class="card-body">


<?php

$cod = filter_input(INPUT_POST,'cod',FILTER_SANITIZE_NUMBER_INT);

$result_automovel = "SELECT * FROM automovel WHERE COD=$cod";

$resultado = mysqli_query($conn,$result_automovel);

?>



<form action="./auto_alt_atualiza.php" method="post">


<?php

if($row_automovel = mysqli_fetch_assoc($resultado)){


?>


<div class="alert alert-success text-center">

    <strong>
        Veículo encontrado na base de dados!
    </strong>

</div>



<div class="row">


    <div class="col-md-3 mb-3">

        <label class="form-label">
            Código
        </label>

        <input
            type="number"
            class="form-control"
            name="cod"
            id="cod"
            placeholder="<?php echo $row_automovel['COD']; ?>">

    </div>



    <div class="col-md-9 mb-3">

        <label class="form-label">
            Placa
        </label>

        <input
            type="text"
            class="form-control"
            name="placa"
            id="placa"
            placeholder="<?php echo $row_automovel['PLACA']; ?>">

    </div>


</div>




<div class="row">


    <div class="col-md-6 mb-3">

        <label class="form-label">
            Fabricante
        </label>

        <input
            type="text"
            class="form-control"
            name="fabricante"
            id="fabricante"
            placeholder="<?php echo $row_automovel['FABRICANTE']; ?>">

    </div>



    <div class="col-md-6 mb-3">

        <label class="form-label">
            RENAVAN
        </label>

        <input
            type="text"
            class="form-control"
            name="renavan"
            id="renavan"
            placeholder="<?php echo $row_automovel['RENAVAN']; ?>">

    </div>


</div>




<div class="row">


    <div class="col-md-6 mb-3">

        <label class="form-label">
            Ano
        </label>

        <input
            type="text"
            class="form-control"
            name="ano"
            id="ano"
            placeholder="<?php echo $row_automovel['ANO']; ?>">

    </div>



    <div class="col-md-6 mb-3">

        <label class="form-label">
            Modelo
        </label>

        <input
            type="text"
            class="form-control"
            name="modelo"
            id="modelo"
            placeholder="<?php echo $row_automovel['MODELO']; ?>">

    </div>


</div>




<div class="d-grid mt-4">


    <input
        type="submit"
        name="Atualizar"
        value="Atualizar Veículo"
        class="btn btn-success btn-lg">


</div>



<?php


}else{


?>


<div class="alert alert-danger text-center">

    <strong>
        Veículo NÃO existe na base de dados!
    </strong>

</div>


<?php


}


?>


</form>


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