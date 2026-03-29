<?php
class Produto {
    public $nome;
    public $preco;
    public $quantidade;

    function adicionar($quantidade) {
        $this->quantidade += $quantidade;
    }

    function remover($qtd) {
        if ($qtd <= $this-> quantidade) {
            $this->quantidade -= $quantidade;
        }
    }

    function exibir() {
        echo "$this->nome - R$ $this->preco - Qtd: $this->quantidade";
    }
}

$p = new Produto();
$p->nome = "Mouse";
$p->preco = 50;
$p->quantidade = 10;

$p->adicionar(5);
$p->remover(3);

$p->exibir();
?>