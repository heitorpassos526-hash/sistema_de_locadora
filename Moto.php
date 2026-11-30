<?php
/**
 * Classe: Moto
 * Responsável: Rodrigo Trajano de Carvalho Júnior (RA 2026106090036)
 * Descrição: moto. Cobra a diária e, se rodar mais que o limite de km do
 *            contrato, um valor adicional por quilômetro excedente.
 */

require_once 'Veiculo.php';

class Moto extends Veiculo
{
    private const KM_LIVRE_POR_DIA = 100;
    private const VALOR_KM_EXCEDENTE = 0.50;

    private int $cilindradas;
    private float $kmRodados = 0;

    public function __construct(string $modelo, string $placa, float $valorDiaria, int $cilindradas)
    {
        parent::__construct($modelo, $placa, $valorDiaria);
        $this->cilindradas = $cilindradas;
    }

    public function registrarKmRodados(float $km): void
    {
        if ($km < 0) {
            throw new InvalidArgumentException("A quilometragem não pode ser negativa.");
        }
        $this->kmRodados = $km;
    }

    public function calcularAluguel(int $dias): float
    {
        $kmExcedente = max(0, $this->kmRodados - (self::KM_LIVRE_POR_DIA * $dias));

        return ($this->valorDiaria * $dias) + ($kmExcedente * self::VALOR_KM_EXCEDENTE);
    }

    public function getTipo(): string
    {
        return "Moto";
    }

    public function getCilindradas(): int
    {
        return $this->cilindradas;
    }

    public function getKmRodados(): float
    {
        return $this->kmRodados;
    }
}
