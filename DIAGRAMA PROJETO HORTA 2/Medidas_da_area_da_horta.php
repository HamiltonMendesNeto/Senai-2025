<?php

class MedidasAreaHorta{
    public string $largura;
    public string $comprimento;
    public string $altura;
    public string $espacamentoCaixote;
    public string $larguraSombrete;
    public string $comprimentoSombrete;

    public function verInformacaoHorta(){
        $dados = "Medidas da Horta<br>";
        $dados .= "Largura da Horta: ($this->largura)<br>";
        $dados .= "Comprimento da Horta: ($this->comprimento)<br>";
        $dados .= "Altura da Horta: ($this->altura)<br>";
        $dados .= "Espaçamento dos Caixotes: ($this->espacamentoCaixote)<br>";
        $dados .= "Largura dos Sombretes: ($this->larguraSombrete)<br>";
        $dados .= "Comprimento dos Sombretes: ($this->comprimentoSombrete)<br>";

        return "<p>$dados</p>";
    }
}