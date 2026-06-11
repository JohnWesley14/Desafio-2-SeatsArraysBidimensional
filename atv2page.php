<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    exibirSituacao($_POST['linha'], $_POST['coluna']);
} else {
    echo "Insira linha e coluna de 1 a 4";
}

function consultarAssento($linha, $coluna)
{
    // $assentos = [];
    // for ($i = 1; $i <= 5; $i++) {
    //     array_push($assentos, [rand(0, 1), rand(0, 1), rand(0, 1), rand(0, 1), rand(0, 1)]);
    // }
    $assentos = [
        [0,1,1,1,0],
        [1,0,1,0,0],
        [0,1,0,1,0],
        [1,0,0,1,0],
        [0,1,0,1,0],
    ];
    print_r($assentos);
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

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<script>
    const buttonBack = document.querySelector(".back")

    function voltar() {
        window.location.href = "http://localhost/hello.php"
    }

    
</script>

<body>
    <main>

        <form method="POST">
            <div>

                <label for="linha">Linha</label>
                <input type="number" min="0" max= "4" name="linha" class="inputLinha">
                
                <label for="coluna">Coluna</label>
                <input type="number" min="0" max= "4" name="coluna" class="inputColuna">
            </div>
            
            <input type="submit" value="Enviar">
            
        </form>
        <input type="submit" class="back" onclick="voltar()" value="Voltar para Home"></button>
    </main>

</body>

</html>
