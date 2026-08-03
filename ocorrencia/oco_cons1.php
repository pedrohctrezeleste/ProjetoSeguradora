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

<title>Consulta de Ocorrências - Seguradora SENAC</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-light">


<div class="container py-5">


    <div class="row justify-content-center">


        <div class="col-lg-7">


            <div class="card shadow">


                <div class="card-header bg-warning text-dark text-center">

                    <h2>
                        Consulta de Ocorrências
                    </h2>

                </div>



                <div class="card-body">


                    <h5 class="text-center mb-4">
                        Escolha uma opção de consulta
                    </h5>




                    <div class="card mb-4 border-warning">


                        <div class="card-body">


                            <h5>
                                🔎 Consultar por código
                            </h5>


                            <form action="oco_cons2_pro.php" method="post">


                                <div class="mb-3">


                                    <label class="form-label">
                                        Código da Ocorrência
                                    </label>


                                    <input 
                                        type="text"
                                        class="form-control"
                                        name="cod"
                                        id="cod"
                                        placeholder="Digite o código da ocorrência">


                                </div>



                                <div class="d-grid">


                                    <input 
                                        type="submit"
                                        name="consultar"
                                        value="Consultar"
                                        class="btn btn-warning">


                                </div>


                            </form>


                        </div>


                    </div>






                    <div class="card border-warning">


                        <div class="card-body">


                            <h5>
                                📋 Consultar todas as ocorrências
                            </h5>



                            <form action="oco_consx.php" method="post">


                                <div class="d-grid">


                                    <input 
                                        type="submit"
                                        name="consultar"
                                        value="Ver todas as ocorrências"
                                        class="btn btn-warning">


                                </div>


                            </form>



                        </div>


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