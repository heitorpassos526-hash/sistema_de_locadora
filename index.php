<?php

/**
 * Arquivo: index.php
 * Responsável: Kenttonny (RA 2026106090029)
 * Descrição: arquivo principal para execução do sistema.
 */

require_once 'Veiculo.php';
require_once 'VeiculoIndisponivelException.php';
require_once 'Carro.php';
require_once 'Moto.php';
require_once 'Caminhonete.php';
require_once 'Cliente.php';
require_once 'Locadora.php';

$locadora = new Locadora();

$carro = new Carro(
    "ABC1234",
    "Corolla",
    150
);

$moto = new Moto(
    "DEF5678",
    "CG 160",
    100
);

$caminhonete = new Caminhonete(
    "GHI9012",
    "Hilux",
    250
);

$locadora->adicionarVeiculo($carro);
$locadora->adicionarVeiculo($moto);
$locadora->adicionarVeiculo($caminhonete);

echo "<h2>Teste de Polimorfismo</h2>";

foreach ($locadora->listarVeiculos() as $veiculo) {

    echo $veiculo->getModelo()
        . " - Aluguel para 5 dias: R$ "
        . number_format(
            $veiculo->calcularAluguel(5),
            2,
            ',',
            '.'
        )
        . "<br>";

}

echo "<hr>";

echo "Total de veículos cadastrados: "
    . Veiculo::getTotalVeiculos();

echo "<hr>";

try {

    $locadora->buscarPorPlaca("UUI8899");

} catch (VeiculoIndisponivelException $e) {

    echo "<strong>Exceção capturada:</strong> ";
    echo $e->getMessage();

}






?>
