<?php
//Lógica de negócio
 
require "config.php"; // import = importar código

$rota = $_GET["rota"] ?? "teste";

function listarAnimais($con){
    $stmt = $con->query("SELECT * FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarRacas($con){
    $stmt = $con->query("SELECT raca FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarEspecies($con){
    $stmt = $con->query("SELECT especie FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularIdadeMedia($con){
    $stmt = $con->query("SELECT AVG(idade) AS idade_media FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarServicos($con){
    $stmt = $con->query("SELECT * FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
function listarCategoria($con){
    $stmt = $con->query("SELECT categoria FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
function calcularPreco($con){
    $stmt = $con->query("SELECT AVG(preco) AS preco FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
function calcularDuracao($con){
    $stmt = $con->query("SELECT AVG(duracao_minutos) AS duracao_minutos FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
function jultarAnimaisServicos($con){
    $stmt = $con->query("SELECT * FROM Animais
    INNER JOIN servicos
    ON Animais.id = servicos.id");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

//Listar Serviços
//Listar Preço
//Calcular Preço
//Calcular Duração
//criar uma query q una as duas tabelas - Uso de IA liberado

function teste(){
    echo json_encode(["erro" => "Escolha uma rota válida!"]);
}

switch($rota){
    case('animais'):
        listarAnimais($con);
        break;

    case('racas'):
        listarRacas($con);
        break;

    case('especies'):
        listarEspecies($con);
        break;

    case('mediaidade'):
        calcularIdadeMedia($con);
        break;
    case('servicos'):
        listarServicos($con);
        break;
    case('categoria'):
        listarCategoria($con);
        break;
    case('preco'):
        calcularPreco($con);
        break;
    case('duracao'):
        CalcularDuracao($con);
        break;
    case('listasjuntas'):
        jultarAnimaisServicos($con);
        break;

    default:
        teste();
}
?>
