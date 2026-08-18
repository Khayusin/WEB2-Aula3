<?php
    $email = $_GET['email'];    
    echo "$email <br>";

    If(isset($_GET["promo"])){
         echo "Receber Promoções <br>";
    }else{
        echo "Não receber Promoções <br>";
    }
    If(isset($_GET["noticias"])){
         echo "Receber Noticias <br>";
    }else{
        echo "Não receber Noticias <br>";
    }

    if ($email != NULL && (isset($_GET["noticias"])) || (isset($_GET["promo"]))){
        echo "Assinatura Aceita";
    }else{
        echo "Assinatura Recusada";
    }

    
    
    

?>