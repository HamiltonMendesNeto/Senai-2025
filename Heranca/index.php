<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Herança POO</title>
</head>
<body>

<?php

/*inclui o arquivo Clinete.php no arquivo index*/
require_once './Cliente.php';

$cliente = new Cliente();
$cliente->logradouro = " Rua Antônio Modanez, 111";
$cliente->bairro = "Jd São Francisco";
$msg = $cliente->verEndereco();
echo $msg;


require_once './ClientePessoaFisica.php';
$clientePF = new ClientePessoaFisica();
$clientePF->logradouro = "Av. Itavuvu,6515";
$clientePF->bairro= "Jd Santa Catarina";
$clientePF->nome= "SENAI Sorocaba";
$clientePF->cpf= 1234567890;
$msgPF= $clientePF->verInformacoesUsuario();
echo $msgPF;

require_once './ClientePessoaJuridica.php';
$clientePJ = new ClientePessoaJuridica();
$clientePJ->logradouro = "Av. Jamilton, 8677";
$clientePJ->bairro = "Jd Guilherme Campos";
$clientePJ->nome = "SENAI Cerquilho";
$clientePJ->cnpj = 547457457;
$msgPJ = $clientePJ->verClientePessoaJuridica();
echo $msgPJ;
?>


</body>
</html>