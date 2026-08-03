<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Ocorrência - Seguradora SENAC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h2>
                        Cadastro de Ocorrência
                    </h2>
                </div>
                <div class="card-body">

<?php
    if(isset($_SESSION['msg'])){
        echo $_SESSION['msg'];
        unset($_SESSION['msg']);
    };
?>

<form action="oco_pro.php" method="POST" enctype="multipart/form-data">

    <h5 class="mb-4">
        Dados da Ocorrência
    </h5>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">
                Data
            </label>

            <input 
                type="date"
                class="form-control"
                name="data"
                id="data">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">
                Horário
            </label>

            <input 
                type="time"
                class="form-control"
                name="horario"
                id="horario">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">
            Local
        </label>
        <input 
            type="text"
            class="form-control"
            id="local"
            name="local"
            placeholder="Informe o local da ocorrência">
    </div>

    <div class="mb-3">
    <label class="form-label">
        Descrição
    </label>

    <textarea
        class="form-control"
        name="descricao"
        id="descricao"
        rows="4"
        placeholder="Descreva a ocorrência"></textarea>
</div>

<div class="mb-3">
    <label class="form-label">
        Imagem
    </label>

    <input
        type="file"
        name="imagem"
        class="form-control"
        accept="image/*">
</div>

    <div class="d-grid mt-4">
        <button 
            type="submit"
            class="btn btn-primary btn-lg">
            💾 Salvar Ocorrência
        </button>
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