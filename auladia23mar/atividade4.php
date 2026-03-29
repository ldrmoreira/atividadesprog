<?php
class Aluno {
    public $nome;
    public $nota1;
    public $nota2;

    function media() {
        return ($this->nota1 + $this->nota2) / 2;
    }

    function situacao() {
        if ($this->media() >= 7) {
            return "Aprovado";
        } else {
            return "Reprovado";
        }
    }
}

$a = new Aluno();
$a->nome = "João";
$a->nota1 = 7;
$a->nota2 = 6;

echo "Média: " . $a->media() . "<br>";
echo "Situação: " . $a->situacao();
?>