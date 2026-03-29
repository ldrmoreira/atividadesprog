<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade Funcionários </title>


<?php

class Funcionario {
    public $nome;
    public $cargo;
    public $salario;
    public $data_admissao;

  
    public function exibirInfo() {
        echo "nome:" . $this->nome . "<br>";
        echo "cargo:" . $this->cargo . "<br>";
        echo "salario:" . $this->salario * 12 . "<br>";
        echo "Data de admissão:" . $this->data_admissao . "<br>";
        echo "<hr>";
    }
}

$FUNCIONARIO1 = new Funcionario();
$FUNCIONARIO1->nome  = "Bruno Siqueira";
$FUNCIONARIO1->cargo = "Professor";
$FUNCIONARIO1->salario  =  2000 ;
$FUNCIONARIO1->data_admissao = 2026;




$FUNCIONARIO1-> exibirInfo();
?>

</head>
<body>
    