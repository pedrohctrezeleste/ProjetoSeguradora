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
    <title>Consulta de Clientes - Seguradora SENAC</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow">

                <div class="card-header bg-warning text-dark text-center">
                    <h2>Consulta de Clientes</h2>
                </div>

                <div class="card-body">

                    <h5 class="mb-3">Consultar por Código</h5>

                    <form action="cli_cons2_pro.php" method="post">

                        <div class="mb-3">
                            <label for="cod" class="form-label">Código do Cliente</label>
                            <input
                                type="text"
                                class="form-control"
                                name="cod"
                                id="cod"
                                placeholder="Digite o código do cliente">
                        </div>

                        <div class="d-grid">
                            <input
                                type="submit"
                                name="consultar"
                                value="Consultar Cliente"
                                class="btn btn-primary">
                        </div>

                    </form>

                    <hr class="my-4">

                    <h5 class="mb-3">Consultar Todos os Clientes</h5>

                    <form action="cli_consx.php" method="post">

                        <div class="d-grid">
                            <input
                                type="submit"
                                name="consultar"
                                value="Listar Todos os Clientes"
                                class="btn btn-success">
                        </div>

                    </form>

                </div>

                <div class="card-footer text-center">

                    <a href="./cliente.html" class="btn btn-secondary">
                        🏠 Voltar
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>