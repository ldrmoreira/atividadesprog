<?php

class Funcionario {

    private $nome;
    private $cargo;
    private $salario;

    public function __construct($nome, $cargo, $salario){

        $this->nome = $nome;
        $this->cargo = $cargo;
        $this->salario = $salario;
    }

    public function aumentarSalario($percentual){

        $this->salario =
            $this->salario * (1 + $percentual / 100);
    }

    public function exibir(){

        echo $this->nome . "<br>";
        echo $this->cargo . "<br>";
        echo $this->salario . "<br>";
    }
}

$f = new Funcionario("João", "Programador", 3000);

$f->exibir();

$f->aumentarSalario(15);

$f->exibir();

