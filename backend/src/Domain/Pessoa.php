<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * Entidade de domínio: não conhece HTTP nem banco de dados.
 */
final class Pessoa
{
    public function __construct(
        private readonly ?int $id,
        private readonly string $nome,
        private readonly Cpf $cpf,
        private readonly string $rg,
        private readonly string $nomeGenitora,
        private readonly string $email = '',
        private readonly string $telefone = '',
        private readonly string $endereco = '',
        private readonly string $data_nascimento = '',

    ) {
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function nome(): string
    {
        return $this->nome;
    }

    public function cpf(): Cpf
    {
        return $this->cpf;
    }

    public function rg(): string
    {
        return $this->rg;
    }

    public function nomeGenitora(): string
    {
        return $this->nomeGenitora;
    }

    /**
     * Devolve uma cópia com o identificador atribuído pela persistência.
     * Mantém a entidade imutável, sem expor setter.
     */
    public function email(): string { return $this->email; }

    public function telefone(): string { return $this->telefone; }
    public function endereco(): string { return $this->endereco; }
    public function data_nascimento(): string { return $this->data_nascimento; }

    public function comId(int $id): self
    {
        return new self($id, $this->nome, $this->cpf, $this->rg, $this->nomeGenitora, $this->email, $this->telefone, $this->endereco, $this->data_nascimento);
    }
}
