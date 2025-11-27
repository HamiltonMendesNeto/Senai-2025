<?php
class ClientePessoaJuridica extends Cliente{
    public string $nome;
    public int $cnpj;

    public function verClientePessoaJuridica(){
        $dados = "Endereço da Pessoa Física<br>";
        $dados .= "Endereço: {$this->logradouro}<br>";
        $dados .= "Bairro: {$this->bairro}<br>";
        $dados .= "Nome: {$this->nome}<br>";
        $dados .= "Cnpj: {$this->cnpj}<br>";
        return "<p>$dados<p>";
}
}

?>