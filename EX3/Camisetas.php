<?php
    $Gender = $_GET['gender'];
    $tam = $_GET['tamanho'];
    $Value = 0;
    if($Gender == "feminino" && $tam == "P"){
        $Value = 25 - 5 ;        
    }else if ($Gender == "feminino" && $tam == "M"){
        $Value = 25 + 1;
    } else if($Gender == "feminino" && $tam == "G"){
        $Value = 25 + 10;
    } else if($Gender == "masculino" && $tam == "P"){
        $Value = 30 - 5 ;
    }else if ($Gender == "masculino" && $tam == "M"){
        $Value = 30 + 1;
    } else if($Gender == "masculino" && $tam == "G"){
        $Value = 30 + 10;
    }    

    echo "<strong>Você gastou:<strong>" , $Value;
    
?>