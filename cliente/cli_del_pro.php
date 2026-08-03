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

<title>Seguradora SENAC - Exclusão de Cliente</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-light">


<div class="container py-5">


    <div class="row justify-content-center">


        <div class="col-lg-6">


            <div class="card shadow">


                <div class="card-header bg-danger text-white text-center">

                    <h2>
                        Exclusão de Cliente
                    </h2>

                </div>



                <div class="card-body text-center">


                    <h5 class="mb-4">
                        Resultado da operação
                    </h5>



<?php

$cod = filter_input(INPUT_POST,'cod',FILTER_SANITIZE_NUMBER_INT);

$result_cliente = "DELETE FROM cliente2 WHERE COD=$cod";

$resultado = mysqli_query($conn,$result_cliente);


if(mysqli_affected_rows($conn)){


?>

                    <div class="alert alert-success">

                        <h4>
                            ✅ Sucesso!
                        </h4>

                        <p class="mb-0">
                            Cliente excluído com sucesso!!!
                        </p>

                    </div>


<?php

}else{


?>


                    <div class="alert alert-danger">

                        <h4>
                            ❌ Erro!
                        </h4>

                        <p class="mb-0">
                            Cliente não existe!
                        </p>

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