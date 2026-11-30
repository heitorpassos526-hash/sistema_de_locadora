<?php
/**
 * Classe: VeiculoNaoEncontradoException
 * Responsável: Kenttonny (RA 2026106090029) e Heitor Passos Ferreira (RA: 2026016090037)
 * Descrição: exceção lançada quando um veículo não é encontrado na locadora.
 *            Guarda a placa buscada para facilitar a mensagem de erro.
 */
class VeiculoNaoEncontradoException extends Exception
{
    private ?string $placa;

    public function __construct(string $mensagem = "Veículo não encontrado.", ?string $placa = null)
    {
        parent::__construct($mensagem);
        $this->placa = $placa;
    }

    public function getPlaca(): ?string
    {
        return $this->placa;
    }
}