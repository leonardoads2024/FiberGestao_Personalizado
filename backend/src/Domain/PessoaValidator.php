<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * Validação de campos independente de HTTP e de banco de dados.
 * Devolve os dados normalizados e os erros por campo dentro de um
 * ValidationResult, sem arrays soltos.
 */
final class PessoaValidator implements PessoaValidatorInterface
{
    private const NOME_MINIMO = 3;
    private const NOME_MAXIMO = 120;
    private const RG_MINIMO = 4;
    private const RG_MAXIMO = 20;

    /**
     * @param array<string, mixed> $dados
     */
    public function validar(array $dados): ValidationResult
    {
        $normalizados = [
            'nome' => $this->normalizarEspacos($this->texto($dados, 'nome')),
            'cpf' => preg_replace('/\D+/', '', $this->texto($dados, 'cpf')) ?? '',
            'rg' => $this->texto($dados, 'rg'),
            'nome_genitora' => $this->normalizarEspacos($this->texto($dados, 'nome_genitora')),
        ];

        $email = $this->texto($dados, 'email');
        if (array_key_exists('email', $dados)) $normalizados['email'] = $email;
        $telefone = $this->texto($dados, 'telefone');
        $endereco = $this->texto($dados, 'endereco');
        $nascimento = $this->texto($dados, 'data_nascimento');
        foreach (['telefone'=>$telefone, 'endereco'=>$endereco, 'data_nascimento'=>$nascimento] as $campo=>$valor) {
            if (array_key_exists($campo, $dados)) $normalizados[$campo] = $valor;
        }
        $data = preg_match('/^\d{4}-\d{2}-\d{2}$/D', $nascimento) ? \DateTimeImmutable::createFromFormat('!Y-m-d', $nascimento) : false;
        $erros = array_filter(
            [
                'telefone' => (isset($dados['telefone']) && !is_string($dados['telefone'])) || ($telefone !== '' && (strlen($telefone)>20 || !preg_match('/^[0-9() +\-]+$/D', $telefone) || !preg_match('/^\d{10,11}$/D', preg_replace('/\D/', '', $telefone)))) ? 'Informe um telefone com 10 ou 11 dígitos.' : null,
                'endereco' => (isset($dados['endereco']) && !is_string($dados['endereco'])) || ($endereco !== '' && (mb_strlen($endereco)<5 || mb_strlen($endereco)>200)) ? 'Informe um endereço de 5 a 200 caracteres.' : null,
                'data_nascimento' => (isset($dados['data_nascimento']) && !is_string($dados['data_nascimento'])) || ($nascimento !== '' && (!$data || $data->format('Y-m-d') !== $nascimento || $nascimento < '1900-01-01' || $nascimento > date('Y-m-d'))) ? 'Informe uma data de nascimento válida.' : null,
                'email' => (isset($dados['email']) && !is_string($dados['email'])) || ($email !== '' && (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL))) ? 'Informe um e-mail válido.' : null,
                'nome' => $this->validarNome($normalizados['nome'], 'nome'),
                'cpf' => $this->validarCpf(new Cpf($normalizados['cpf'])),
                'rg' => $this->validarRg($normalizados['rg']),
                'nome_genitora' => $this->validarNome($normalizados['nome_genitora'], 'nome da genitora'),
            ],
            static fn (?string $erro): bool => $erro !== null,
        );

        return new ValidationResult($normalizados, $erros);
    }

    /**
     * @param array<string, mixed> $dados
     */
    private function texto(array $dados, string $campo): string
    {
        $valor = $dados[$campo] ?? '';

        return is_scalar($valor) ? trim((string) $valor) : '';
    }

    private function normalizarEspacos(string $valor): string
    {
        return preg_replace('/\s+/u', ' ', $valor) ?? $valor;
    }

    private function validarNome(string $nome, string $rotulo): ?string
    {
        if ($nome === '') {
            return sprintf('O %s é obrigatório.', $rotulo);
        }

        if (mb_strlen($nome) < self::NOME_MINIMO) {
            return sprintf('O %s deve ter no mínimo %d caracteres.', $rotulo, self::NOME_MINIMO);
        }

        if (mb_strlen($nome) > self::NOME_MAXIMO) {
            return sprintf('O %s deve ter no máximo %d caracteres.', $rotulo, self::NOME_MAXIMO);
        }

        if (preg_match("/^[\p{L}][\p{L} '.-]*$/u", $nome) !== 1) {
            return sprintf('O %s contém caracteres inválidos.', $rotulo);
        }

        return null;
    }

    private function validarCpf(Cpf $cpf): ?string
    {
        if ($cpf->digitos() === '') {
            return 'O CPF é obrigatório.';
        }

        if (strlen($cpf->digitos()) !== 11) {
            return 'O CPF deve conter 11 dígitos.';
        }

        if (!$cpf->valido()) {
            return 'O CPF informado é inválido.';
        }

        return null;
    }

    private function validarRg(string $rg): ?string
    {
        if ($rg === '') {
            return 'O RG é obrigatório.';
        }

        if (mb_strlen($rg) < self::RG_MINIMO || mb_strlen($rg) > self::RG_MAXIMO) {
            return sprintf('O RG deve ter entre %d e %d caracteres.', self::RG_MINIMO, self::RG_MAXIMO);
        }

        if (preg_match('#^[A-Za-z0-9./\- ]+$#', $rg) !== 1) {
            return 'O RG contém caracteres inválidos.';
        }

        return null;
    }
}
