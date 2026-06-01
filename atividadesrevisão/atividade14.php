<?php

class Estoque {

    private $produtos = [];

    public function adicionarProduto($nome, $quantidade){

        $this->produtos[] = [
            "nome" => $nome,
            "qtd" => $quantidade
        ];
    }

    public function listarProdutos(){

        foreach($this->produtos as $p){

            echo $p["nome"] . " - " .
                 $p["qtd"] . "<br>";
        }
    }
}

$e = new Estoque();

$e->adicionarProduto("Mouse", 10);
$e->adicionarProduto("Teclado", 5);
$e->adicionarProduto("Monitor", 2);

$e->listarProdutos();

?>
