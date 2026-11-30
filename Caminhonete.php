<?php
/**
 * Classe: Caminhonete
 * Autora: Talia Rillari Queiroz da Costa
 * RA: 2026106090034
 * Descrição: representa um veículo do tipo caminhonete na locadora.
 */
require_once 'Veiculo.php';

class Caminhonete extends Veiculo
{
    private float $capacidadeCarga;
    private bool $tracao4x4;

    public function __construct(
        string $modelo,
        string $placa,
        float $valorDiaria,
        float $capacidadeCarga = 1000.0,
        bool $tracao4x4 = true
    ) {
        parent::__construct($modelo, $placa, $valorDiaria);
        $this->capacidadeCarga = $capacidadeCarga;
        $this->tracao4x4 = $tracao4x4;
    }

    public function getCapacidadeCarga(): float
    {
        return $this->capacidadeCarga;
    }

    public function isTracao4x4(): bool
    {
        return $this->tracao4x4;
    }

    public function getTipo(): string
    {
        return 'Caminhonete';
    }

    public function calcularAluguel(int $dias): float
    {
        return $this->valorDiaria * $dias;
    }
}
