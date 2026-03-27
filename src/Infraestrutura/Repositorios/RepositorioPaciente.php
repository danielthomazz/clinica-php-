<?php

namespace Luizlins\Projeto01\Infraestrutura\Repositorios;

use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Dominio\Repositorios\RepositorioPacienteInterface;
use Luizlins\Projeto01\Infraestrutura\Persistencia\FabricaConexao;
use Luizlins\Projeto01\Infraestrutura\Configuracoes\Telefone;
use DateTimeImmutable;
use PDO;
use PDOStatement;

class RepositorioPaciente implements RepositorioPacienteInterface
{
    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = FabricaConexao::criarConexao();
    }

    public function listar(): array
    {
        $sqlQuery = "SELECT * FROM pacientes;";
        $stmt = $this->conexao->query($sqlQuery);

        return $this->hidratar($stmt);
    }

    public function inserir(Paciente $paciente): bool
    {
        $inserirQuery = "INSERT INTO pacientes (
            cpf,
            nome,
            telefone,
            data_nascimento
        ) VALUES (
            :cpf,
            :nome,
            :telefone,
            :data_nascimento
        );";

        $stmt = $this->conexao->prepare($inserirQuery);

        $telefone = null;
        $telefones = $paciente->recuperarTelefone();

        if (!empty($telefones) && $telefones[0] instanceof Telefone) {
            $telefone = $telefones[0]->recuperarNumero();
        }

        return $stmt->execute([
            ':cpf' => $paciente->recuperarCpf(),
            ':nome' => $paciente->recuperarNome(),
            ':telefone' => $telefone,
            ':data_nascimento' => $paciente->recuperarDataNascimento()->format('Y-m-d H:i:s'),
        ]);
    }

    public function deletar(Paciente $paciente): bool
    {
        $stmt = $this->conexao->prepare("DELETE FROM pacientes WHERE cpf = :cpf;");
        return $stmt->execute([':cpf' => $paciente->recuperarCpf()]);
    }
    
    public function atualizar(Paciente $paciente): bool
    {
        $atualizarQuery = "UPDATE pacientes
                            SET
                                nome = :nome,
                                telefone = :telefone,
                                data_nascimento = :data_nascimento
                            WHERE
                                cpf = :cpf;";

        $stmt = $this->conexao->prepare($atualizarQuery);

        $telefone = null;
        $telefones = $paciente->recuperarTelefone();

        if (!empty($telefones) && $telefones[0] instanceof Telefone) {
            $telefone = $telefones[0]->recuperarNumero();
        }

        return $stmt->execute([
            ':nome' => $paciente->recuperarNome(),
            ':telefone' => $telefone,
            ':data_nascimento' => $paciente->recuperarDataNascimento()->format('Y-m-d H:i:s'),
            ':cpf' => $paciente->recuperarCpf(),
        ]);
    }

    public function recuperar(Paciente $paciente): ?Paciente
    {
        $stmt = $this->conexao->prepare("SELECT * FROM pacientes WHERE cpf = :cpf;");
        $stmt->execute([':cpf' => $paciente->recuperarCpf()]);

        $registro = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$registro) {
            return null;
        }

        $telefone = null;
        if (!empty($registro['telefone'])) {
            $telefone = new Telefone($registro['telefone']);
        }

        return new Paciente(
            $registro['cpf'], 
            $registro['nome'],
            $telefone ? [$telefone] : [],
            new DateTimeImmutable($registro['data_nascimento'])
        );
    }

    private function hidratar(PDOStatement $stmt): array
    {
        $listaDados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $listaPacientes = [];

        foreach ($listaDados as $paciente) {
            $telefone = null;
            if (!empty($paciente['telefone'])) {
                $telefone = new Telefone($paciente['telefone']);
            }

            $listaPacientes[] = new Paciente(
                $paciente['cpf'], 
                $paciente['nome'],
                $telefone ? [$telefone] : [],
                new DateTimeImmutable($paciente['data_nascimento'])
            );
        }

        return $listaPacientes;
    }
}

