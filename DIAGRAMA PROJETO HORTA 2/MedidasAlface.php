<?php
class medidasAlface{
    public string $tamanho_alface;
    public string $largura_alface;  
    public string $altura_alface;
    public string $dia;

    public function verAlface(){
        $dados = "Informações da horta <br>";
        $dados .= "Tamanho do alface: {$this->tamanho_alface}<br>";
        $dados .= "Largura do alface: {$this->largura_alface}<br>";
        $dados .= "Altura do alface: {$this->altura_alface}<br>";
        $dados .= "Dias: {$this->dia}<br>";

        return "<p>$dados</p>";
    }
}


?>
