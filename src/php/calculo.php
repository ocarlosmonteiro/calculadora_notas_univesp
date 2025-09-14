<?php
    $nota_prova = $_REQUEST["nota_prova"];
    $media_ava =  $_REQUEST["media_ava"];
    $resultado = ($nota_prova * 0.60) + ($media_ava * 0.40);

    if($resultado >= 5)
    {
        $resultado = "<p>$resultado</p>";
        $situacao = "<p>Você está aprovado 🎉</p>";
    }
    else
    {
        $resultado = "<p>$resultado</p>";
        $situacao = "<p>Você está reprovado ‼️</p>";
    }
?>