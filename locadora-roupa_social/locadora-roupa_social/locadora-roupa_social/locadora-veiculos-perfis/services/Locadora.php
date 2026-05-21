<?php
namespace Services;
use Models\{Maniquim, Terno, Vestido};

/**
 * Classe responsável por gerenciar as operações da locadora
 */
class Locadora {
    private array $maniquims = [];

    public function __construct() {
        $this->carregarmaniquims();
    }

    /**
     * Carrega os veículos do arquivo JSON
     */
    private function carregarmaniquims(): void {
        if (file_exists(ARQUIVO_JSON)) {
            $dados = json_decode(file_get_contents(ARQUIVO_JSON), true);
            foreach ($dados as $dado) {
                if ($dado['tipo'] === 'Terno') {
                    $maniquim = new Terno($dado['modelo'], $dado['tamanho']);
                } else {
                    $maniquim = new Vestido($dado['modelo'], $dado['tamanho']);
                }
                $maniquim->setDisponivel($dado['disponivel']);
                $this->maniquims[] = $maniquim;
            }
        }
    }

    /**
     * Salva os veículos no arquivo JSON
     */
    private function salvarmaniquims(): void {
        $dados = [];
        foreach ($this->maniquims as $maniquim) {
            $dados[] = [
                'tipo' => ($maniquim instanceof Terno) ? 'Terno' : 'Vestido',
                'modelo' => $maniquim->getModelo(),
                'tamanho' => $maniquim->getTamanho(),
                'disponivel' => $maniquim->isDisponivel()
            ];
        }
        
        // Cria o diretório se não existir
        $dir = dirname(ARQUIVO_JSON);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        
        file_put_contents(ARQUIVO_JSON, json_encode($dados, JSON_PRETTY_PRINT));
    }

    /**
     * Adiciona um novo veículo à locadora
     */
    public function adicionarmaniquim(Maniquim $maniquim): void {
        $this->maniquims[] = $maniquim;
        $this->salvarmaniquims();
    }

    /**
     * Remove um veículo da locadora
     */
    public function deletarmaniquim(string $modelo, string $tamanho): string {
        foreach ($this->maniquims as $key => $maniquim) {
            if ($maniquim->getModelo() === $modelo && $maniquim->getTamanho() === $tamanho) {
                unset($this->maniquims[$key]);
                $this->maniquims = array_values($this->maniquims);
                $this->salvarmaniquims();
                return "Veículo '{$modelo}' removido com sucesso!";
            }
        }
        return "Veículo não encontrado.";
    }

    /**
     * Aluga um veículo por um número específico de dias
     */
    public function alugarmaniquim(string $modelo, int $dias = 1): string {
        foreach ($this->maniquims as $maniquim) {
            if ($maniquim->getModelo() === $modelo && $maniquim->isDisponivel()) {
                $valorAluguel = $maniquim->calcularAluguel($dias);
                $mensagem = $maniquim->alugar();
                $this->salvarmaniquims();
                return $mensagem . " Valor do aluguel: R$ " . number_format($valorAluguel, 2, ',', '.');
            }
        }
        return "Veículo não disponível.";
    }

    /**
     * Devolve um veículo alugado
     */
    public function devolvermaniquim(string $modelo): string {
        foreach ($this->maniquims as $maniquim) {
            if ($maniquim->getModelo() === $modelo && !$maniquim->isDisponivel()) {
                $mensagem = $maniquim->devolver();
                $this->salvarmaniquims();
                return $mensagem;
            }
        }
        return "Veículo não encontrado ou já está disponível.";
    }

    /**
     * Retorna a lista de todos os veículos
     */
    public function listarmaniquims(): array {
        return $this->maniquims;
    }

    /**
     * Calcula uma previsão de valor do aluguel
     */
    public function calcularPrevisaoAluguel(string $tipo, int $dias): float {
        if ($tipo === 'Terno') {
            return (new Terno('', ''))->calcularAluguel($dias);
        }
        return (new Vestido('', ''))->calcularAluguel($dias);
    }
}
