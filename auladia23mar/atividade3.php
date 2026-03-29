<?php
class Carro {
    public $marca;
    public $modelo;
    public $cor;

    function acelerar() {
        echo "Acelerando...<br>";
    }

    function frear() {
        echo "Freando...<br>";
    }

    function exibir() {
        echo "$this->marca - $this->modelo - $this->cor<br>";
    }
}

$c = new Carro();
$c->marca = "Ford";
$c->modelo = "Ka";
$c->cor = "Preto";

$c->acelerar();
$c->frear();
$c->exibir();
?>