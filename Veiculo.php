<?php
/**
 * Classe: Veiculo (abstrata)
 * Responsável: Heitor Passos Ferreira (RA: 2026106090037)
 * Descrição: contrato comum de qualquer veículo da locadora.
 */
abstract class Veiculo
{
    /** Constante: limite máximo de dias de um aluguel. */
    public const DIAS_MAXIMOS = 30;

    /** Membro estático: conta quantos veículos já foram criados. */
    private static int $totalVeiculos = 0;

    private int $id;
    protected string $modelo;
    protected string $placa;
    protected float $valorDiaria;
    private bool $disponivel = true;

    public function __construct(string $modelo, string $placa, float $valorDiaria)
    {
        self::$totalVeiculos++;
        $this->id = self::$totalVeiculos;
        $this->modelo = $modelo;
        $this->placa = $placa;
        $this->valorDiaria = $valorDiaria;
    }

    /** Cada tipo de veículo calcula o aluguel do seu jeito. */
    abstract public function calcularAluguel(int $dias): float;

    /** Nome do tipo, usado na exibição. */
    abstract public function getTipo(): string;

    public static function getTotalVeiculos(): int
    {
        return self::$totalVeiculos;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getModelo(): string
    {
        return $this->modelo;
    }

    public function getPlaca(): string
    {
        return $this->placa;
    }

    public function getValorDiaria(): float
    {
        return $this->valorDiaria;
    }

    public function setValorDiaria(float $valor): void
    {
        if ($valor <= 0) {
            throw new InvalidArgumentException("A diária deve ser maior que zero.");
        }
        $this->valorDiaria = $valor;
    }

    public function isDisponivel(): bool
    {
        return $this->disponivel;
    }

    public function setDisponivel(bool $disponivel): void
    {
        $this->disponivel = $disponivel;
    }

    public function __toString(): string
    {
        $status = $this->disponivel ? "Disponível" : "Alugado";
        return sprintf(
            "[#%d] %s - %s (%s) | Diária: R$ %s | %s",
            $this->id,
            $this->getTipo(),
            $this->modelo,
            $this->placa,
            number_format($this->valorDiaria, 2, ',', '.'),
            $status
        );
    }
}
