<?php

$email = $_GET['Email'];
$senha = $_GET['Senha'];

if($email == "fulano@email.com" && $senha == "1234Thanos"){
    echo "Acesso garantido Cuiudo";
} else{
    echo "Acesso não garantido Macio";
}
?>