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


    <div class="row justify-content-center">


        <div class="col-lg-6">


            <div class="card shadow">


                <div class="card-header bg-warning text-dark text-center">

                    <h2>
                        Consulta de Veículos
                    </h2>

                </div>



                <div class="card-body">


                    <h5 class="text-center mb-4">
                        Escolha uma opção de consulta
                    </h5>



                    <form action="auto_cons2_pro.php" method="post">


                        <label class="form-label">
                            Consultar por Código do Veículo
                        </label>


                        <div class="input-group mb-4">


                            <input 
                                type="text" 
                                class="form-control"
                                name="cod"
                                id="cod"
                                placeholder="Digite o código do veículo">


                            <button 
                                type="submit"
                                name="consultar"
                                class="btn btn-warning">

                                🔎 Consultar

                            </button>


                        </div>


                    </form>




                    <hr>




                    <form action="auto_consx.php" method="post">


                        <div class="d-grid">


                            <button 
                                type="submit"
                                name="consultar"
                                class="btn btn-primary">

                                📋 Consultar Todos os Veículos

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