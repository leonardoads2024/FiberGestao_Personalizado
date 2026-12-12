# FiberGestão — trabalho de Programação Web

Projeto didático baseado no CRUD de pessoas fornecido na disciplina. Mantém HTML, CSS, JavaScript e PHP, com API REST e Docker.

## Alterações
- Identidade visual em azul-ciano, azul escuro e laranja; cartões e campos ajustados.
- Banco de produção MySQL 8.4 no lugar de SQLite. Tabelas `pessoas` e `planos` são criadas automaticamente. O SQLite permanece somente como fixture dos testes unitários originais.
- Cadastro original de pessoas preservado, acrescido de e-mail, telefone, endereço e data de nascimento opcionais, validado no frontend e no backend.
- Novo formulário de planos de internet: nome, velocidades de download e upload em Mbps, mensalidade e status ativo/inativo. Permite cadastrar, listar, editar e excluir.
- Validadores de CPF, RG e nomes preservados; novas regras de e-mail, telefone, endereço, data de nascimento, velocidade inteira de 1 a 10000, preço positivo com duas casas decimais e status permitido.

## Executar no Windows
1. Extraia o ZIP e abra a pasta FiberGestao no VS Code (a pasta que contém docker-compose.yml).
2. Abra o Docker Desktop e aguarde o motor iniciar.
3. No terminal do VS Code execute `docker compose up --build`.
4. Acesse http://localhost:8080. API: http://localhost:8081/health.
5. Para desligar, execute `docker compose down`. Os dados persistem no volume mysql-data.

Use somente dados fictícios. As credenciais do Compose são locais, de demonstração.

## Testes
- `docker compose --profile testes run --rm frontend-testes`
- `docker compose --profile testes run --rm unidade`
- `docker compose --profile testes run --rm testes`

Nesta atualização foram executados os testes JavaScript (62 casos) e a análise sintática PHP. A suíte PHP local não pôde ser concluída por falta das extensões mbstring e PDO SQLite; Docker/MySQL não estão disponíveis neste ambiente. Valide os cadastros localmente antes de entregar.

A inicialização acrescenta as novas colunas ao banco anterior sem excluir registros. Para planos antigos, o upload inicial é preenchido com a velocidade de download e deve ser conferido/editado.
