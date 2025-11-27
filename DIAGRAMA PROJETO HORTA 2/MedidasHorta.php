<?php

class MedidasCaixotesHorta{
    public string $Largura_caixote;
    public string $Comprimento_caixote;
    public string $Altura_caixote;
    public string $Espacamento_caixote;
    public string $Altura_sombrete;
    public string $Comprimento_sombrete;
    public string $Largura_sombrete;



    public function verInformacaoHorta(){
        $dados = "Medidas da Horta<br>";
        $dados .= "Largura Caixotes : {$this->Largura_caixote}<br>";
        $dados .= "Comprimento Caixotes : {$this->Comprimento_caixote}<br>";
        $dados .= "Altura Caixotes : {$this->Altura_caixote}<br>";
        $dados .= "Espaçamento Caixotes : {$this->Espacamento_caixote}<br>";
        $dados .= "Altura Sombrete : {$this->Altura_sombrete}<br>";
        $dados .= "Comprimento Sombrete : {$this->Comprimento_sombrete}<br>";
        $dados .= "Largura Sombrete : {$this->Largura_sombrete}<br>";

        return "<p>$dados</p>";

    }
}

?>
