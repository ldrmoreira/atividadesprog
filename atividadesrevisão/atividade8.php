<?php

class Livro {

    private $titulo;
    private $autor;
    private $paginas;

    public function __construct($titulo, $autor, $paginas){

        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->paginas = $paginas;
    }

    public function exibir(){

        echo "Título: " . $this->titulo . "<br>";
        echo "Autor: " . $this->autor . "<br>";
        echo "Páginas: " . $this->paginas . "<br><br>";
    }
}

$l1 = new Livro("Dom Casmurro", "Machado de Assis", 250);
$l2 = new Livro("Harry Potter", "J.K Rowling", 400);

$l1->exibir();
$l2->exibir();

?>

