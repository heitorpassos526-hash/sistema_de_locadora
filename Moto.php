<?php
/**
 * Classe: Moto
 * Responsável: Rodrigo Trajano de Carvalho Júnior (RA: 2026106090036)
 * Descrição: moto. Cobra diária simples + taxa fixa de capacete por aluguel.
 */
class Moto extends Item
{
    private const TAXA_CAPACETE = 15.00;

    private int $cilindradas;

    public function __construct(string $modelo, string $placa, float $valorDiaria, int $cilindradas)
    {
        parent::__construct($modelo, $placa, $valorDiaria);
        $this->cilindradas = $cilindradas;
    }

    public function calcularAluguel(int $dias): float
    {
        return ($this->valorDiaria * $dias) + self::TAXA_CAPACETE;
    }

    public function getTipo(): string
    {
        return "Moto";
    }

    public function getCilindradas(): int
    {
        return $this->cilindradas;
    }
}