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
<title>Consulta Clientes - Seguradora SENAC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="text-center mb-4">

        <h1 class="display-5">
            Seguradora SENAC
        </h1>

        <h3 class="text-muted">
            Consulta todos os clientes
        </h3>

    </div>

<?php

$result_cliente = "SELECT * FROM cliente2";
$resultado = mysqli_query($conn, $result_cliente);

?>

<div class="card shadow">

    <div class="card-header bg-warning text-dark text-center">
        <h3>
            Clientes Cadastrados
        </h3>
    </div>

    <div class="card-body">

        <div class="table-responsive">

        <table class="table table-striped table-hover table-bordered">

            <thead class="table-dark">

                <tr>
                    <th>CÓDIGO</th>
                    <th>NOME</th>
                    <th>RG</th>
                    <th>CPF</th>
                    <th>TELEFONE</th>
                    <th>CEP</th>
                    <th>LOGRADOURO</th>
                    <th>BAIRRO</th>
                    <th>LOCALIDADE</th>
                    <th>UF</th>
                </tr>

            </thead>

            <tbody>

            <?php while($row_cliente = mysqli_fetch_assoc($resultado)) { ?>

                <tr>
                    <td>
                        <?php echo $row_cliente['COD']; ?>
                    </td>
                    <td>
                        <?php echo $row_cliente['NOME']; ?>
                    </td>
                    <td>
                        <?php echo $row_cliente['RG']; ?>
                    </td>
                    <td>
                        <?php echo $row_cliente['CPF']; ?>
                    </td>
                    <td>
                        <?php echo $row_cliente['TELEFONE']; ?>
                    </td>
                    <td>
                        <?php echo $row_cliente['CEP']; ?>
                    </td>
                    <td>
                        <?php echo $row_cliente['LOGRADOURO']; ?>
                    </td>
                    <td>
                        <?php echo $row_cliente['BAIRRO']; ?>
                    </td>
                    <td>
                        <?php echo $row_cliente['LOCALIDADE']; ?>
                    </td>
                    <td>
                        <?php echo $row_cliente['UF']; ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
        </div>
    </div>
    <div class="card-footer text-center">
        <a href="./cliente.html" class="btn btn-secondary">
            🏠 Voltar ao Menu
        </a>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>