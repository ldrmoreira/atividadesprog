<?php
class Retangulo {
    public $base;
    public $altura;

    function area() {
        return $this->base * $this->altura;
    }

    function perimetro() {
        return 2 * ($this->base + $this->altura);
    }
}

$r = new Retangulo();
$r->base = 5;
$r->altura = 3;

echo "Área: " . $r->area() . "<br>";
echo "Perímetro: " . $r->perimetro();
?>