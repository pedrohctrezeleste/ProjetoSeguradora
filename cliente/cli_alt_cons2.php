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
    <title>Seguradora SENAC - Atualização de Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h2>Atualização de Cliente</h2>
                </div>
                <div class="card-body">
                    <h5 class="text-center mb-4">Consulta por Código</h5>

<?php
    $cod = filter_input(INPUT_POST,'cod',FILTER_SANITIZE_NUMBER_INT);
    $result_cliente = "SELECT * FROM cliente2 WHERE COD=$cod";
    $resultado = mysqli_query($conn,$result_cliente);
?>
<form action="./cli_alt_atualiza.php" method="post">

<?php
if($row_cliente = mysqli_fetch_assoc($resultado)){
?>

<div class="alert alert-success text-center">
    <strong>Cliente encontrado na base de dados!</strong>
</div>

<div class="row">
    <div class="col-md-2 mb-3">
        <label class="form-label">Código</label>
        <input
            type="number"
            class="form-control"
            name="cod"
            id="cod"
            placeholder="<?php echo $row_cliente['COD']; ?>">
    </div>

    <div class="col-md-10 mb-3">
        <label class="form-label">Nome</label>
        <input
            type="text"
            class="form-control"
            name="nome"
            id="nome"
            placeholder="<?php echo $row_cliente['NOME']; ?>">
    </div>
</div>

<div class="row">

    <div class="col-md-4 mb-3">
        <label class="form-label">RG</label>
        <input
            type="text"
            class="form-control"
            name="rg"
            id="rg"
            placeholder="<?php echo $row_cliente['RG']; ?>">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">CPF</label>
        <input
            type="text"
            class="form-control"
            name="cpf"
            id="cpf"
            placeholder="<?php echo $row_cliente['CPF']; ?>">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Telefone</label>
        <input
            type="text"
            class="form-control"
            name="telefone"
            id="telefone"
            placeholder="<?php echo $row_cliente['TELEFONE']; ?>">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">CEP</label>
        <input
            type="text"
            class="form-control"
            name="cep"
            id="cep"
            placeholder="<?php echo $row_cliente['CEP']; ?>">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Logradouro</label>
        <input
            type="text"
            class="form-control"
            name="logradouro"
            id="logradouro"
            placeholder="<?php echo $row_cliente['LOGRADOURO']; ?>">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Bairro</label>
        <input
            type="text"
            class="form-control"
            name="bairro"
            id="bairro"
            placeholder="<?php echo $row_cliente['BAIRRO']; ?>">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Localidade</label>
        <input
            type="text"
            class="form-control"
            name="localidade"
            id="localidade"
            placeholder="<?php echo $row_cliente['LOCALIDADE']; ?>">
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">UF</label>
        <input
            type="text"
            class="form-control"
            name="uf"
            id="uf"
            placeholder="<?php echo $row_cliente['UF']; ?>">
    </div>
</div>

<div class="d-grid mt-4">
    <input
        type="submit"
        name="Atualizar"
        value="Atualizar Cliente"
        class="btn btn-success btn-lg">
</div>

<?php
}else{
?>

<div class="alert alert-danger text-center">
    <strong>Cliente NÃO existe na base de dados!</strong>
</div>

<div class="text-center mt-4">
    <a href="./cli_alt_cons.php" class="btn btn-warning">
        Nova Consulta
    </a>
</div>

<?php
}
?>
</form>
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