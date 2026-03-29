<?php
class Triangulo {
    public $l1;
    public $l2;
    public $l3;
    public $base;
    public $altura;

    function area() {
        return ($this->base * $this->altura) / 2;
    }

    function tipo() {
        if ($this->l1 == $this->l2 && $this->l1 == $this->l3) {
            return "Equilátero";
        } elseif ($this->l1 == $this->l2 || $this->l1 == $this->l3 || $this->l2 == $this->l3) {
            return "Isósceles";
        } else {
            return "Escaleno";
        }
    }
}

$t = new Triangulo();
$t->l1 = 3;
$t->l2 = 3;
$t->l3 = 3;
$t->base = 4;
$t->altura = 3;

echo "Área: " . $t->area() . "<br>";
echo "Tipo: " . $t->tipo();
?>