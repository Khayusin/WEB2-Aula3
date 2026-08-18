<?php
    $Gender = $_GET['gender'];
    $tam = $_GET['tamanho'];
    $Value = 0;
    $Qtd = $_GET['quantidade'];

    if($Gender == "feminino" && $tam == "P"){
        $Value = 25 - 5 ;        
    } else if ($Gender == "feminino" && $tam == "M"){
        $Value = 25 + 1;
    } else if($Gender == "feminino" && $tam == "G"){
        $Value = 25 + 10;
    } else if($Gender == "masculino" && $tam == "P"){
        $Value = 30 - 5 ;
    } else if ($Gender == "masculino" && $tam == "M"){
        $Value = 30 + 1;
    } else if($Gender == "masculino" && $tam == "G"){
        $Value = 30 + 10;
    }    


    $Desconto = $Qtd * 3;
    $ValueTotal = $Value * $Qtd; 
    
    $ValDesconto = $ValueTotal - ($ValueTotal * ($Desconto / 100)); 
    Echo "Valor unitário: " . $Value . "<br>";
    echo "Valor total: " . $ValueTotal . "<br>";
    echo "Valor com desconto aplicado: R$ " . $ValDesconto;  
?>