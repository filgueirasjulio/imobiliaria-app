# Imobiliaria-App Constitution

## Core Principles

### I. Monolithic Docker-first
O repositório é monolítico (`app/` + `base/`) e a pilha deve ser executada via Docker Compose
localizado em `base/`. Desenvolvimento e validação de features precisam ser reproduzíveis
com `docker-compose up` e sem passos manuais extras além da configuração de `.env`.

### II. PHP Code Standards (PSR + typing)
O código PHP deve seguir PSR-1, PSR-12 (estilo) e PSR-4 (autoload). Type hints e return
types devem ser usados sempre que possível. Nomes de classes, métodos e variáveis em
inglês e alinhados às convenções do Laravel.

### III. Layered Architecture (Repositories / Services / DTOs)
Separação clara de responsabilidades: Controllers finos delegam a `Services`; lógica de
acesso a dados encapsulada em `Repositories`; `DTOs` para transportar dados entre
camadas; `Form Requests` para validação; `API Resources` para respostas JSON.
Reutilização através de Helpers, Traits, Eloquent Scopes e Componentes Blade.

### IV. JavaScript Standards & Tooling
Seguir guia de estilo (Airbnb ou equivalente). Usar `ESLint` + `Prettier` para lint/format.
Organizar scripts em módulos reutilizáveis; evitar duplicação lógica entre arquivos.

### V. Testing, Observability & API Documentation
- Testes automatizados: Priorizar Unit e Feature tests para `Services` e `Repositories`.
- Observabilidade: logging estruturado e métricas onde aplicável.
- Documentação de API (Swagger/OpenAPI) deve ser gerada/atualizada junto de cada
	feature que altera ou adiciona endpoints.

## Constraints & Tools

- Banco de dados: PostgreSQL (migrations obrigatórias, seeders, factories).
- Cache/Queues: Redis para cache, sessões e filas.
- Armazenamento de arquivos: MinIO (S3-compatible) configurado como disk do Laravel;
	uploads em produção NÃO devem usar filesystem local.
- Documentação: Swagger/OpenAPI (ex: l5-swagger) mantida atualizada.
- Toda a stack orquestrada por `base/docker-compose.yml`.

## Development Workflow

- Branch por feature/spec seguindo Spec Kit; commits com Conventional Commits.
- Cada feature deve ter `spec.md`, `plan.md` e `tasks.md` conforme templates.
- CI: executar lint, testes, geração de docs (OpenAPI) e gates que validam
	conformidade com a constituição.
- Pré-commit hooks recomendados: lint, php-cs-fixer, composer, testes rápidos.
- Revisões de código: PRs devem incluir evidência de testes, migrações e atualização
	do Swagger quando aplicável.

## Governance

Esta constituição define regras mínimas obrigatórias para desenvolvimento. Alterações
seguem semver:

- MAJOR: remoção/redefinição incompatível de princípios.
- MINOR: adição de novos princípios ou seções materiais.
- PATCH: clarificações, correções de texto ou pequenos ajustes.

Amendamentos:
- Mudanças propostas devem vir em PR com motivo, plano de migração (se aplicável)
	e referência ao ticket/feature que justifica a alteração.
- Revisão: pelo menos 2 revisores e aprovação de um mantenedor sênior antes da
	ratificação.

Conformidade:
- PRs devem documentar (no checklist) quais princípios da constituição eles atendem.
- O time é responsável por manter a documentação (Swagger, README de deploy) em
	sincronia com mudanças de arquitetura.

**Version**: 1.0.0 | **Ratified**: 2026-07-14 | **Last Amended**: 2026-07-14
