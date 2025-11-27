<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIAGRAMA PROJETO HORTA</title>
</head>
<body>
<?php

require_once './Controle_de_dados.php';

$controle_dados = new ControleDados();
$controle_dados->temperatura_do_ar= "30,6°C";
$controle_dados->pressao_do_ar= "94,2";
$controle_dados->luz= 15350;
$controle_dados->umidade= "56,%";
$controle_dados->temperatura_do_terra= "17,3°C";
$msgDados= $controle_dados-> verControleDados();
echo $msgDados;

require_once './MedidasHorta.php';

    $Medidas = new MedidasCaixotesHorta();
    $Medidas-> Largura_caixote = "1.30 M";
    $Medidas-> Comprimento_caixote = "5.20 M";
    $Medidas-> Altura_caixote = "24 CM";
    $Medidas-> Espacamento_caixote = "80 CM";
    $Medidas-> Altura_sombrete = "2.20 M";
    $Medidas-> Comprimento_sombrete = "9.60 M";
    $Medidas-> Largura_sombrete = "5.30 M";
    $msgHorta = $Medidas->verInformacaoHorta();
    echo $msgHorta;


    require_once './MedidasAlface.php';

$alface = new medidasAlface();
$alface->tamanho_alface = "6 cm";
$alface->largura_alface = "7 cm";
$alface->altura_alface = "10 cm";
$alface->dia = "7";
$visualizar= $alface-> verAlface();
echo $visualizar;



require_once './Medidas_da_area_da_horta.php';

$Medidas = new MedidasAreaHorta();
$Medidas -> largura = "1,30 M";
$Medidas -> comprimento = "5,20 M";
$Medidas -> altura = "2,20 M";
$Medidas -> espacamentoCaixote = "80 CM";
$Medidas -> larguraSombrete = "5,31 M";
$Medidas -> comprimentoSombrete = "9,60 M";
$msgHorta = $Medidas -> verInformacaoHorta();
echo $msgHorta;

?>    
</body>
</html>