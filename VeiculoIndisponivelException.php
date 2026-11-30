<?php
/**
 * Classe: VeiculoIndisponivelException
 * Responsável: Heitor Passos Ferreira (RA 2026106090037) e Kenttonny Belarmino da Silva Nonato (RA 2026106090029)
 * Descrição: exceção lançada quando o veículo não pode ser alugado, seja porque a
 *            placa não existe na locadora, seja porque ele já está alugado.
 */
class VeiculoIndisponivelException extends Exception
{
    private ?string $placa;

    public function __construct(string $mensagem = "Veículo indisponível.", ?string $placa = null)
    {
        parent::__construct($mensagem);
        $this->placa = $placa;
    }

    public function getPlaca(): ?string
    {
        return $this->placa;
    }
}
