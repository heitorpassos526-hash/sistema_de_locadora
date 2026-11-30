<?php
/**
 * Classe: Locadora
 * Responsável: Kenttonny Belarmino da Silva Nonato (RA 2026106090029)
 * Descrição: gerencia os veículos disponíveis para aluguel, o aluguel e a devolução.
 */

require_once 'Veiculo.php';
require_once 'VeiculoIndisponivelException.php';

class Locadora
{
    private array $veiculos = [];

    public function adicionarVeiculo(Veiculo $veiculo): void
    {
        $this->veiculos[] = $veiculo;
    }

    public function listarVeiculos(): array
    {
        return $this->veiculos;
    }

    public function buscarPorPlaca(string $placa): Veiculo
    {
        foreach ($this->veiculos as $veiculo) {
            if ($veiculo->getPlaca() === $placa) {
                return $veiculo;
            }
        }

        throw new VeiculoIndisponivelException(
            "Veículo com placa {$placa} não encontrado.",
            $placa
        );
    }

   
    
    public function alugar(string $placa, int $dias): float
    {
        if ($dias < 1 || $dias > Veiculo::DIAS_MAXIMOS) {
            throw new InvalidArgumentException(
                "O aluguel deve ser de 1 a " . Veiculo::DIAS_MAXIMOS . " dias."
            );
        }

        $veiculo = $this->buscarPorPlaca($placa);

        if (!$veiculo->isDisponivel()) {
            throw new VeiculoIndisponivelException(
                "O veículo {$veiculo->getModelo()} ({$placa}) já está alugado.",
                $placa
            );
        }

        $veiculo->setDisponivel(false);

        return $veiculo->calcularAluguel($dias);
    }

    public function devolver(string $placa): void
    {
        $this->buscarPorPlaca($placa)->setDisponivel(true);
    }
}

?>
