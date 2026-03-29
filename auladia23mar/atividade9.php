<?php
class Pessoa {
    public $nome;
    public $idade;

    function exibir() {
        echo "Nome: $this->nome <br>";
        echo "Idade: $this->idade <br>";
    }
}

$p = new Pessoa();
$p->nome = "Carlos";
$p->idade = 20;

$p->exibir();
?>