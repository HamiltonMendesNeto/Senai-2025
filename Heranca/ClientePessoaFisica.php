<?php

/* Extenda junta as duas class*/
class ClientePessoaFisica extends Cliente{
    public string $nome;
    public int $cpf;

     /* colocar o (.=) para aparecer as variaveis*/
    public function verInformacoesUsuario(){
        $dados = "Endereço da Pessoa Física<br>";
        $dados .= "Endereço: {$this->logradouro}<br>";
        $dados .= "Bairro: {$this->bairro}<br>";
        $dados .= "Nome: {$this->nome}<br>";
        $dados .= "Cpf: {$this->cpf}<br>";
        return "<p>$dados<p>";
    }

}
?>
