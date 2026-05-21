<?php
namespace Models;
use Interfaces\Locavel;

/**
 * Classe que representa uma Vestido no sistema
 */
class Vestido extends Maniquim implements Locavel {
    public function calcularAluguel(int $dias): float {
        return $dias * DIARIA_VESTIDO;
    }

    public function alugar(): string {
        if ($this->disponivel) {
            $this->disponivel = false;
            return "Vestido '{$this->modelo}' alugado com sucesso!";
        }
        return "Vestido '{$this->modelo}' não está disponível.";
    }

    public function devolver(): string {
        if (!$this->disponivel) {
            $this->disponivel = true;
            return "Vestido '{$this->modelo}' devolvido com sucesso!";
        }
        return "Vestido '{$this->modelo}' já está na locadora.";
    }
}