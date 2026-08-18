<?php

$veiculo = $_GET['Transporte'];
$veiculo = trim($veiculo);
$veiculo = strtolower($veiculo);

    echo "<h1>Paizão você está andando de: </h1>";
if($veiculo == "carro"){
    echo "<img src='Carro.png' alt='Descrição da imagem'>";
} else if($veiculo == "moto"){
    echo "<img src='Moto.png' alt='Descrição da imagem'>";
} else if($veiculo == "ônibus"){
    echo "<img src='Ônibus.png' alt='Descrição da imagem'>";  
} else if($veiculo == "trator"){
    echo "<img src='Trator.png' alt='Descrição da imagem'>"; 
}else{
    echo "<img src='Van.png' alt='Descrição da imagem'>"; 
}

?>