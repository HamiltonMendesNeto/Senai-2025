<?php
/* Class Pai(Cliente)*/
class Cliente{
    public string $logradouro;
    public string $bairro;

    public function verEndereco(){
        return "<p> Endereço: {$this->logradouro} </br>Bairro: {$this->bairro}</p>";
    }
}


?>
