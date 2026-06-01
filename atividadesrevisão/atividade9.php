<?php

class ContaBancaria {

    private $titular;
    private $saldo;

    public function __construct($titular){

        $this->titular = $titular;
        $this->saldo = 0;
    }

    public function depositar($valor){

        if($valor > 0){
            $this->saldo += $valor;
        }
    }

    public function sacar($valor){

        if($valor <= $this->saldo){
            $this->saldo -= $valor;
        } else {
            echo "Saldo insuficiente";
        }
    }

    public function getSaldo(){
        return $this->saldo;
    }
}

$c = new ContaBancaria("Laura");

$c->depositar(500);
$c->sacar(200);

echo "Saldo: R$ " . $c->getSaldo();

?>

