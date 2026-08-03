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

<title>Consulta de Veículos - Seguradora SENAC</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-light">


<div class="container py-5">


    <div class="text-center mb-4">

        <h1>
            Seguradora SENAC
        </h1>

        <h3 class="text-muted">
            Consulta todos os veículos
        </h3>

    </div>



<?php

$result_automovel = "SELECT * FROM automovel";

$resultado = mysqli_query($conn, $result_automovel);

?>



<div class="card shadow">


    <div class="card-header bg-warning text-dark text-center">

        <h3>
            Veículos Cadastrados
        </h3>

    </div>



    <div class="card-body">


        <div class="table-responsive">


            <table class="table table-striped table-hover table-bordered">


                <thead class="table-dark">

                    <tr>

                        <th>CÓDIGO</th>

                        <th>PLACA</th>

                        <th>FABRICANTE</th>

                        <th>RENAVAN</th>

                        <th>ANO</th>

                        <th>MODELO</th>

                    </tr>

                </thead>



                <tbody>


                <?php while($row_automovel = mysqli_fetch_assoc($resultado)) { ?>


                    <tr>


                        <td>
                            <?php echo $row_automovel['COD']; ?>
                        </td>


                        <td>
                            <?php echo $row_automovel['PLACA']; ?>
                        </td>


                        <td>
                            <?php echo $row_automovel['FABRICANTE']; ?>
                        </td>


                        <td>
                            <?php echo $row_automovel['RENAVAN']; ?>
                        </td>


                        <td>
                            <?php echo $row_automovel['ANO']; ?>
                        </td>


                        <td>
                            <?php echo $row_automovel['MODELO']; ?>
                        </td>


                    </tr>


                <?php } ?>


                </tbody>


            </table>


        </div>


    </div>



    <div class="card-footer text-center">


        <a href="./automovel.html" class="btn btn-secondary">

            🏠 Voltar ao Menu

        </a>


    </div>



</div>


</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>