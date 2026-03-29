<?php
class Circulo {
    public $raio;

    function area() {
        return pi() * $this->raio * $this->raio;
    }

    function perimetro() {
        return 2 * pi() * $this->raio;
    }
}

$c = new Circulo();
$c->raio = 5;

echo "Área: " . $c->area() . "<br>";
echo "Perímetro: " . $c->perimetro();
?>