<?php
session_start();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cadastro de Automóvel - Seguradora SENAC</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-light">


<div class="container py-5">


    <div class="row justify-content-center">


        <div class="col-lg-7">


            <div class="card shadow">


                <div class="card-header bg-primary text-white text-center">

                    <h2>
                        Cadastro de Automóvel
                    </h2>

                </div>



                <div class="card-body">


<?php

if(isset($_SESSION['msg'])){

    echo $_SESSION['msg'];

    unset($_SESSION['msg']);

};

?>



<form action="auto_pro.php" method="POST">


    <h5 class="mb-4">
        Dados do Automóvel
    </h5>



    <div class="mb-3">

        <label class="form-label">
            Placa
        </label>

        <input 
            type="text" 
            class="form-control"
            id="placa" 
            name="placa">

    </div>




    <div class="row">


        <div class="col-md-6 mb-3">

            <label class="form-label">
                Fabricante
            </label>

            <input 
                type="text"
                class="form-control"
                id="fabricante"
                name="fabricante">

        </div>



        <div class="col-md-6 mb-3">

            <label class="form-label">
                RENAVAN
            </label>

            <input 
                type="text"
                class="form-control"
                id="renavan"
                name="renavan">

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
                id="ano"
                name="ano">

        </div>



        <div class="col-md-6 mb-3">

            <label class="form-label">
                Modelo
            </label>

            <input 
                type="text"
                class="form-control"
                id="modelo"
                name="modelo">

        </div>


    </div>



    <div class="d-grid mt-4">


        <button type="submit" class="btn btn-primary btn-lg">

            💾 Salvar Automóvel

        </button>


    </div>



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