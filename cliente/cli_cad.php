<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastro de Cliente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h2>Cadastro de Cliente</h2>
                </div>
                <div class="card-body">

                    <?php
                    if(isset($_SESSION['msg'])){
                        echo $_SESSION['msg'];
                        unset($_SESSION['msg']);
                    }
                    ?>

                    <form action="cli_pro.php" method="POST">

                        <h5 class="mb-3">Dados do Cliente</h5>

                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" class="form-control" name="nome" id="nome">
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">RG</label>
                                <input type="text" class="form-control" name="rg" id="rg">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">CPF</label>
                                <input type="text" class="form-control" id="cpf" name="cpf">
                            </div>

                        </div>

                        <div class="mb-4">
                            <label class="form-label">Telefone</label>
                            <input type="text" class="form-control" name="telefone" id="telefone">
                        </div>

                        <hr>

                        <h5 class="mb-3">Endereço</h5>

                        <div class="row">

                            <div class="col-md-4 mb-3">
                                <label class="form-label">CEP</label>
                                <input type="text" class="form-control" id="cep" name="cep">
                            </div>

                            <div class="col-md-8 mb-3">
                                <label class="form-label">Logradouro</label>
                                <input type="text" class="form-control" id="logradouro" name="logradouro">
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-5 mb-3">
                                <label class="form-label">Bairro</label>
                                <input type="text" class="form-control" id="bairro" name="bairro">
                            </div>

                            <div class="col-md-5 mb-3">
                                <label class="form-label">Localidade</label>
                                <input type="text" class="form-control" id="localidade" name="localidade">
                            </div>

                            <div class="col-md-2 mb-3">
                                <label class="form-label">UF</label>
                                <input type="text" class="form-control" id="uf" name="uf">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="./cliente.html" class="btn btn-secondary">
                                🏠 Voltar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                💾 Salvar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
//consulta cep via : https://viacep.com.br/ws/01001000/json/

document.getElementById("cep").addEventListener("keyup",function(){

let cep = this.value.replace(/\D/g,'');

if(cep.length !=8){
  return;
}

fetch(`https://viacep.com.br/ws/${cep}/json/`)
.then(response =>response.json())
.then(dados=>{

  if(dados.erro){
    alert("CEP não encontrado!!!");
    document.getElementById("logradouro").value = "";
    document.getElementById("bairro").value = "";
    document.getElementById("localidade").value = "";
    document.getElementById("uf").value = "";
    return;
  }

//retorna resultado da api

    document.getElementById("logradouro").value = dados.logradouro;
    document.getElementById("bairro").value = dados.bairro;
    document.getElementById("localidade").value = dados.localidade;
    document.getElementById("uf").value = dados.uf;

})
.catch(function(){
  alert("Erro ao acessar a API ViaCEP!");
});

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>