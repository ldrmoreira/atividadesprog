<?php
class Conta {
    public $saldo;

    function deposito($valor) {
        $this->saldo += $valor;
    }

    function saque($valor) {
        if ($valor <= $this->saldo) {
            $this->saldo -= $valor;
        }
    }
}

$c = new Conta();
$c->saldo = 1000;

$c->deposito(500);
$c->saque(200);

echo "Saldo: " . $c->saldo;
?>