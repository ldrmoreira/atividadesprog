<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade Livros </title>
</head>
<body>
    

<?php

class Livro {
    public $titulo;
    public $autor;
    public $num_paginas;
    public $ano_publicacao;

  
    public function exibirInfo() {
        echo "Título: " . $this->titulo . "<br>";
        echo "Autor: " . $this->autor . "<br>";
        echo "Número de páginas: " . $this->num_paginas . "<br>";
        echo "Ano de publicação: " . $this->ano_publicacao . "<br>";
        echo "<hr>";
    }
}


$livro1 = new Livro();
$livro1->titulo = "Jantar secreto";
$livro1->autor = "Raphael Montes";
$livro1->num_paginas = "368 páginas";
$livro1->ano_publicacao = 2016;

$livro2 = new Livro();
$livro2->titulo = "A empregada";
$livro2->autor = "Freida McFadden";
$livro2->num_paginas = "304 páginas." ;
$livro2->ano_publicacao = 2022;

$livro3 = new Livro();
$livro3->titulo = "Verity";
$livro3->autor = "Collem Hoover";
$livro3->num_paginas = 320;
$livro3->ano_publicacao = 2018;


$livro1->exibirInfo();
$livro2->exibirInfo();
$livro3->exibirInfo();

?></body></html>