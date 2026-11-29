<?php
/**
 * Classe: Carro
 * Responsável: Rodrigo Trajano de Carvalho Júnior (RA 2026106090036)
 * Descrição: carro para passeio. Aluguéis de 3 dias ou mais ganham 5% de desconto.
 */

require_once 'Veiculo.php';

class Carro extends Veiculo
{
    private int $portas;

    public function __construct(string $modelo, string $placa, float $valorDiaria, int $portas = 4)
    {
        parent::__construct($modelo, $placa, $valorDiaria);
        $this->portas = $portas;
    }

    public function calcularAluguel(int $dias): float
    {
        $total = $this->valorDiaria * $dias;
        if ($dias >= 3) {
            $total *= 0.95; // desconto de 5% a partir de 3 dias
        }
        return $total;
    }

    public function getTipo(): string
    {
        return "Carro";
    }

    public function getPortas(): int
    {
        return $this->portas;
    }
}