<?php

session_start();
include_once("../conexao.php");

// dados da ocorrência

$data = $_POST['data'];
$horario = $_POST['horario'];
$local = $_POST['local'];
$descricao = $_POST['descricao'];
$imagem = $_FILES['imagem'];

$nomeImagem = "";

//O time() evita que duas imagens com o mesmo nome sobrescrevam uma à outra.
if ($imagem['error'] == 0) {

    $nomeImagem = time() . "_" . basename($imagem['name']);

    if (!move_uploaded_file($imagem['tmp_name'], "../upload/" . $nomeImagem)) {

        $_SESSION['msg'] = "
        <div class='alert alert-danger text-center'>
            Erro ao enviar a imagem.
        </div>";

        header("Location: oco_cad.php");
        exit();
    }
}


$sql = "INSERT INTO ocorrencias(data, horario, local, descricao, imagem)
VALUES('$data','$horario','$local','$descricao','$nomeImagem')";

$resultado_ocorrencia = mysqli_query($conn,$sql);

if($conn->affected_rows == 1){

    $_SESSION['msg'] = "

    <div class='alert alert-success text-center'>
        ✅ Ocorrência cadastrada com sucesso!!!
    </div>

    ";

}else{

    $_SESSION['msg'] = "

    <div class='alert alert-danger text-center'>
        ❌ Ocorrência não cadastrada!!!
    </div>

    ";

}
header("location:ocorrencia.html");
    exit();
    
?>