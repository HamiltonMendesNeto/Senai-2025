<?php

class ControleDados{
    public string $temperatura_do_ar;
    public string $pressao_do_ar;
    public int $luz;
    public string $umidade;
    public string $temperatura_do_terra;

    
    public function verControleDados(){
        $dados = "Controle de dados da horta<br>";
        $dados .= "Temperatura do ar: {$this->temperatura_do_ar}<br>";
        $dados .= "Pressão do ar: {$this->pressao_do_ar}<br>";
        $dados .= "Luz: {$this->luz}<br>";
        $dados .= "Umidade: {$this->umidade}<br>";
        $dados .= "Temperatura da terra: {$this->temperatura_do_terra}<br>";
        return "<p>$dados</p>";
    }

}
?>
