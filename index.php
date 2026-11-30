<?php
/**
 * Arquivo: index.php
 * Responsável: Kenttonny Belarmino da Silva Nonato (RA 2026106090029)
 * Descrição: arquivo principal. Monta a locadora, demonstra o polimorfismo
 *            e o tratamento das exceções customizadas.
 */

require_once 'Veiculo.php';
require_once 'VeiculoIndisponivelException.php';
require_once 'Carro.php';
require_once 'Moto.php';
require_once 'Caminhonete.php';
require_once 'Cliente.php';
require_once 'Locadora.php';

function moeda(float $valor): string
{
    return "R$ " . number_format($valor, 2, ',', '.');
}

$locadora = new Locadora();

$carro = new Carro("Corolla", "ABC1234", 150);
$moto = new Moto("CG 160", "DEF5678", 18, 160);
$caminhonete = new Caminhonete("Hilux", "GHI9012", 250);

$locadora->adicionarVeiculo($carro);
$locadora->adicionarVeiculo($moto);
$locadora->adicionarVeiculo($caminhonete);

$moto->registrarKmRodados(850);

echo "<h2>4Wheels - Locadora de Veículos</h2>";

foreach ($locadora->listarVeiculos() as $veiculo) {
    echo $veiculo->getTipo() . " " . $veiculo->getModelo()
        . " - Aluguel para 7 dias: " . moeda($veiculo->calcularAluguel(7))
        . "<br>";
}

echo "<hr>";
echo "Total de veículos cadastrados: " . Veiculo::getTotalVeiculos();
echo "<hr>";

$cliente = new Cliente("Maria Souza", "000.000.000-00", "12345678900", "(69) 99999-0000");

echo "<h2>Aluguéis</h2>";

try {
    $total = $locadora->alugar("ABC1234", 7);
    echo "{$cliente->getNome()} alugou o Corolla por 7 dias: " . moeda($total) . "<br>";

    echo "Tentando alugar o mesmo carro de novo...<br>";
    $locadora->alugar("ABC1234", 3);
} catch (VeiculoIndisponivelException $e) {
    echo "<strong>Exceção capturada:</strong> " . $e->getMessage() . "<br>";
}

try {
    echo "Tentando alugar uma placa inexistente...<br>";
    $locadora->alugar("UUI8899", 2);
} catch (VeiculoIndisponivelException $e) {
    echo "<strong>Exceção capturada:</strong> " . $e->getMessage() . "<br>";
}

try {
    echo "Tentando alugar por 45 dias...<br>";
    $locadora->alugar("DEF5678", 45);
} catch (InvalidArgumentException $e) {
    echo "<strong>Exceção capturada:</strong> " . $e->getMessage() . "<br>";
}

$locadora->devolver("ABC1234");
echo "<hr>Corolla devolvido.";


?>
