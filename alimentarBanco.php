<?php

use Luizlins\Projeto01\Dominio\Modulos\Medico;
use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Infraestrutura\Configuracoes\Telefone;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioMedico;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioPaciente;

require_once "vendor/autoload.php";

try {
    $repositorioMedico = new RepositorioMedico();
    $repositorioPaciente = new RepositorioPaciente();

    $medicos = [
        new Medico(null, "CRM/PI 10100", "Ana Paiva", "Cardiologista"),
        new Medico(null, "CRM/PI 10101", "Bruno Silva", "Pediatra"),
    ];

    foreach ($medicos as $medico) {
        if ($repositorioMedico->inserir($medico)) {
            echo "Médico inserido: " . $medico->recuperarNome() . "\n";
        }
    }

    $pacientes = [
        new Paciente(
            "123.456.789-09",
            "Alice Santos",
            [new Telefone("86999999999")],
            new DateTimeImmutable("1990-05-15")
        ),
        new Paciente(
            "987.654.321-00",
            "Carlos Pereira",
            [new Telefone("86988888888")],
            new DateTimeImmutable("1982-11-30")
        ),
    ];

    foreach ($pacientes as $paciente) {
        if ($repositorioPaciente->inserir($paciente)) {
            echo "Paciente inserido: " . $paciente->recuperarNome() . "\n";
        }
    }

    echo "Banco populado com dados fictícios.\n";
} catch (Exception $e) {
    echo "Erro ao popular o banco: " . $e->getMessage() . "\n";
}
