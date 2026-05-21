<?php
namespace Models;

/**
 * Classe abstrata base para todos os tipos de veículos
 */
abstract class Maniquim {
    protected string $modelo;
    protected string $tamanho;
    protected bool $disponivel;

    public function __construct(string $modelo, string $tamanho) {
        $this->modelo = $modelo;
        $this->tamanho = $tamanho;
        $this->disponivel = true;
    }

    /**
     * Calcula o valor do aluguel baseado na quantidade de dias
     */
    abstract public function calcularAluguel(int $dias): float;

    public function isDisponivel(): bool {
        return $this->disponivel;
    }

    public function getModelo(): string {
        return $this->modelo;
    }

    public function getTamanho(): string {
        return $this->tamanho;
    }

    public function setDisponivel(bool $disponivel): void {
        $this->disponivel = $disponivel;
    }
}