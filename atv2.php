<?php
function consultarAssento($linha, $coluna)
{
       $assentos = [
        [0,1,1,1,0],
        [1,0,1,0,0],
        [0,1,0,1,0],
        [1,0,0,1,0],
        [0,1,0,1,0],
    ];
    
    // print_r($assentos);
    echo "Assento[$linha][$coluna] está ";
    if (($linha < 0 || $linha > 4) || ($coluna < 0 || $coluna > 4)) {
        return "POSIÇÃO INVÁLIDA";
    } else if ($assentos[$linha][$coluna] == 1) {
        return "OCUPADO";
    } else if ($assentos[$linha][$coluna] == 0) {
        return "LIVRE";
    }
}
function exibirSituacao($linha, $coluna)
{
    echo consultarAssento($linha, $coluna);
}
exibirSituacao(2, 3);
