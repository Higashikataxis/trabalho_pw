<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1> Questão 1</h1>
    <?php
$nome = "Pedro";
$ano = 2007;
$anoAtual = 2026;
$idade = $anoAtual - $ano;
 



echo " Olá $nome, vc tem $idade anos de idade";
?>


<h1> Questão 2</h1>

<?php 
$questão = "2";
$num1 = 22;
$num2 = 13;

echo "Os numeros são " .  $num1 . " e " . $num2 ;

$soma = $num1 + $num2;
$subtracao = $num1 - $num2;
$multiplicacao = $num1 * $num2;
$divisao = $num1 / $num2;

echo " onde a soma dá " . $soma . "  subitração dá " . $subtracao .", e divisão dá ". $divisao .", e multiplicação dá " . $multiplicacao ?>


<h1> Questão 3 </h1>

<?php 

$idade = 44;

if (!is_int($idade) || $idade < 0) {
    echo "Idade inválida. Digite um número inteiro positivo.";
    exit; 
}

 if ($idade < 18) {
    echo "Menor de idade.";
} elseif ($idade >= 18 && $idade < 60) {
    echo "Maior de idade.";
} else {
    echo "Idoso.";
}

?>

<h1> Questão 4 </h1>


<?php 

$numero = 33; 
if ($numero == 0)  
    echo "é par ";
else
    echo "é impar"


?>

<h1> Questão 5 </h1> 

<?php

$alunos = array("Pedro", "Gustavo", "Alvaro", "Rhyan", "Gabriel" );

foreach ($alunos as $aluno) {


       echo "Oi aluno $aluno  <br>";
} 

?>

<h1> Questão 6 </h1>


    <?php 

        $numeros = array( "22", "12", "7", "47", "8" );
        foreach ($numeros as $numero) {
            if ($numero >= 10){ 
                echo  "$numero\n";
            } 
        }
    ?>

    <h1> Questão 7 </h1>

    <?php 

    $livro = array  (
    "titulo" => " O Hobbit",
    "autor" => " J.J.K Tokien",
    "anodePublicação" =>  1935

    );

    

    echo "titulo:" . $livro["titulo"] . "<br>";
    echo "autor:" . $livro["autor"] . "<br>";
    echo "Ano de publicação:" . $livro["anodePublicação"] . "<br>";


    



    ?>

    <h1> Questão 8 </h1>
    <?php 

    $produtos = array(
        "Nintendo Swith 1"=> 1300,
        "Nintendo Swith 2"=> 3200,
        "Xbox Series X" => 4000,
        "Play Station" => 4100, 

    );
    
    foreach ($produtos as $produto => $valor) {
        echo "" . $produto . " - " . $valor . "<br>";

    }

?>

<h1> Questão 9 </h1>

<?php 

function validarEmail ($email) {
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Email válido";
} else{
    echo "Email invalido";
}

}

$email = "testepedro@gmail.com";
validarEmail ($email);

?>

<h1> Questão 10 </h1>


<?php

$numeros = array (100, 200, 300, 400); 

$dobro = array_map(function($n) {
    return $n * 2; 
}, $numeros);

print_r($dobro);

?>

</body>

</html>           