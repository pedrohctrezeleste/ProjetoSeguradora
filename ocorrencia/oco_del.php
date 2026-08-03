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
<title>Excluir Ocorrência - Seguradora SENAC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-6">

            <div class="card shadow">

                <div class="card-header bg-danger text-white text-center">

                    <h2>
                        Exclusão de Ocorrência
                    </h2>

                </div>

                <div class="card-body">

                    <div class="alert alert-warning text-center">

                        ⚠️ Informe o código da ocorrência que deseja excluir.

                    </div>

                    <form action="oco_del_pro.php" method="post">

                        <div class="mb-4">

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
                                value="Excluir Ocorrência"
                                class="btn btn-danger btn-lg">

                        </div>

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