<?php

class Retangulo {

    private $largura;
    private $altura;

    public function __construct($largura, $altura){

        $this->largura = $largura;
        $this->altura = $altura;
    }

    public function calcularArea(){

        return $this->largura * $this->altura;
    }
}

$r1 = new Retangulo(10, 5);
$r2 = new Retangulo(8, 4);

echo $r1->calcularArea();

?>

