<?php

namespace Luizlins\Projeto01\Dominio\Modulos;

use DateTimeImmutable;
use Luizlins\Projeto01\Infraestrutura\Configuracoes\Telefone;

class Paciente {

    public function __construct(
        private string $cpf,
        private string $nome,
        private array $telefone,
        private DateTimeImmutable $dataNascimento
    ) {
        $this->cpf = $this->validarCpf($cpf);
        $this->telefone = $this->normalizarTelefones($telefone);
    }

    private function validarCpf(string $cpf): string
    {
        $digitos = preg_replace('/\D/', '', $cpf);

        if (strlen($digitos) !== 11) {
            throw new \Exception("CPF inválido: deve conter 11 dígitos");
        }

        if (preg_match('/^(\d)\1{10}$/', $digitos)) {
            throw new \Exception("CPF inválido: sequência repetida");
        }

        for ($t = 9; $t < 11; $t++) {
            $soma = 0;

            for ($c = 0; $c < $t; $c++) {
                $soma += intval($digitos[$c]) * (($t + 1) - $c);
            }

            $resto = (10 * $soma) % 11;
            if ($resto === 10) {
                $resto = 0;
            }

            if (intval($digitos[$t]) !== $resto) {
                throw new \Exception('CPF inválido');
            }
        }

        return $digitos;
    }

    private function normalizarTelefones(array $telefones): array
    {
        return array_map(function ($telefone) {
            if ($telefone instanceof Telefone) {
                return $telefone;
            }

            return new Telefone((string) $telefone);
        }, $telefones);
    }

    public function recuperarCpf(): string
    {
        return $this->cpf;
    }

    public function recuperarNome(): string
    {
        return $this->nome;
    }

    public function recuperarTelefone(): array
    {
        return $this->telefone;
    }

    public function recuperarDataNascimento(): DateTimeImmutable
    {
        return $this->dataNascimento;
    }

}
