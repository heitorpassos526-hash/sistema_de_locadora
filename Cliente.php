<?php

class Cliente
{
    private string $nome;
    private string $cpf;
    private string $cnh;
    private string $telefone;

    public function __construct(string $nome, string $cpf, string $cnh, string $telefone)
    {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->cnh = $cnh;
        $this->telefone = $telefone;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getCpf(): string
    {
        return $this->cpf;
    }

    public function getCnh(): string
    {
        return $this->cnh;
    }

    public function getTelefone(): string
    {
        return $this->telefone;
    }
}