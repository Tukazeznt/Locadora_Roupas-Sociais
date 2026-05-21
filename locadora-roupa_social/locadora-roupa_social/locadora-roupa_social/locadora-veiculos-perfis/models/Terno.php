<?php
namespace Models;
use Interfaces\Locavel;

/**
 * Classe que representa um Terno no sistema
 */
class Terno extends Maniquim implements Locavel {
    public function calcularAluguel(int $dias): float {
        return $dias * DIARIA_TERNO;
    }

    public function alugar(): string {
        if ($this->disponivel) {
            $this->disponivel = false;
            return "Terno '{$this->modelo}' alugado com sucesso!";
        }
        return "Terno '{$this->modelo}' não está disponível.";
    }

    public function devolver(): string {
        if (!$this->disponivel) {
            $this->disponivel = true;
            return "Terno '{$this->modelo}' devolvido com sucesso!";
        }
        return "Terno '{$this->modelo}' já está na locadora.";
    }
}