# Tarefas: MVP Gestão Imobiliária

**Feature**: 001-mvp-gestao-imobiliaria

**Entrada**: `spec.md`, `plan.md`, `data-model.md`, `contracts/`

---

## Fase 1: Configuração (Infraestrutura Compartilhada)

- [ ] T001 Inicializar esqueleto do projeto Laravel e dependências do composer (arquivo raiz: `composer.json`)
- [ ] T002 Configurar Docker Compose e arquivos de ambiente (copiar/validar `base/docker-compose.yml`, `.env.example`)
- [ ] T003 [P] Adicionar configuração de disk S3 MinIO em `config/filesystems.php` e `.env` (DSN MinIO)
- [ ] T004 [P] Adicionar configuração de Redis e filas (`config/queue.php`, `.env`) e validar conectividade
- [ ] T005 Configurar lint e formatação: `php-cs-fixer`, `pint`, arquivos de configuração do `eslint`

---

## Fase 2: Fundacional (Pré-requisitos Bloqueantes)

- [ ] T006 Criar migration da tabela `users` e o modelo `app/Models/User.php` (usuário corretor básico)
- [ ] T007 [P] Implementar scaffolding de autenticação (rotas, controllers, middleware `Auth`)
- [ ] T008 Configurar acesso ao banco e runner de migrations base (`database/migrations/.gitkeep`)
- [ ] T009 [P] Adicionar adaptador de armazenamento e helper para uploads de imagens (`app/Services/StorageService.php`)
- [ ] T010 Criar exceptions base e handler de erros para API (`app/Exceptions/ApiException.php`, `app/Http/Middleware/ApiExceptionHandler.php`)
- [ ] T011 [P] Adicionar configuração do gerador OpenAPI/Swagger (l5-swagger) e endpoint inicial de docs
- [ ] T012 Criar factories e seeders iniciais: `database/factories/UserFactory.php`, `database/seeders/DatabaseSeeder.php`
- [ ] T013 [P] Adicionar esqueleto de job de CI que rode lint, testes e geração do swagger (`.github/workflows/ci.yml`)

---

## Fase 3: User Story 1 - Gestão de Imóveis (Prioridade: P1) 🎯 MVP

**Objetivo**: CRUD de imóveis com upload de fotos e publicação para vitrine pública

**Teste Independente**: Corretor autenticado cria imóvel completo com fotos e publica; imóvel aparece na vitrine pública.

- [ ] T014 [P] [US1] Criar migration `database/migrations/xxxx_create_imoveis_table.php` e o modelo `app/Models/Imovel.php`
- [ ] T015 [P] [US1] Criar migration e modelo para `imovel_fotos` (ou `media` polimórfico) e `app/Models/ImovelFoto.php`
- [ ] T016 [US1] Implementar `app/Http/Requests/ImovelRequest.php` com regras de validação
- [ ] T017 [US1] Implementar `app/Services/ImovelService.php` (lógica de negócio: criar/atualizar, tratar fotos, publicar)
- [ ] T018 [US1] Implementar `app/Http/Controllers/Admin/ImovelController.php` com endpoints CRUD (admin)
- [ ] T019 [US1] Adicionar rotas API em `routes/api.php` e rotas web admin em `routes/web.php` (grupo admin, middleware auth)
- [ ] T020 [US1] Implementar tratamento de upload de fotos em `app/Http/Controllers/Admin/ImovelController.php` usando `StorageService`
- [ ] T021 [US1] Adicionar views Blade admin `resources/views/admin/imoveis/index.blade.php`, `form.blade.php`, `show.blade.php`
- [ ] T022 [US1] Adicionar API Resource `app/Http/Resources/ImovelResource.php` para respostas JSON
- [ ] T023 [US1] Criar seeder `database/seeders/ImovelSeeder.php` e factory `database/factories/ImovelFactory.php`
- [ ] T024 [P] [US1] Adicionar testes de feature: `tests/Feature/AdminImovelCrudTest.php` (create/update/publish/delete) e `tests/Feature/ImovelPhotoUploadTest.php`

---

## Fase 4: User Story 2 - Busca e Filtro Público (Prioridade: P1)

**Objetivo**: Endpoints públicos da vitrine com filtros e paginação

**Teste Independente**: Visitante filtra por tipo/valor/localização e obtém somente imóveis publicados e disponíveis.

- [ ] T025 [P] [US2] Implementar endpoint público de listagem `GET /api/imoveis` (controller `app/Http/Controllers/Public/ImovelController.php`)
- [ ] T026 [P] [US2] Implementar serviço de busca `app/Services/ImovelSearchService.php` suportando filtros (tipo, finalidade, faixa_valor, cidade, bairro, quartos)
- [ ] T027 [US2] Adicionar paginação + tamanho padrão de página e configuração de ordenação (`config/app.php` ou `config/pagination.php`)
- [ ] T028 [US2] Implementar validação de query params `app/Http/Requests/ImovelSearchRequest.php`
- [ ] T029 [US2] Adicionar views públicas Blade `resources/views/imoveis/index.blade.php` e `show.blade.php`
- [ ] T030 [US2] Criar testes de contrato `tests/Feature/PublicImovelSearchTest.php` garantindo apenas resultados publicados/disponíveis
- [ ] T031 [P] [US2] Adicionar camada de cache para buscas comuns (`app/Services/ImovelCacheService.php`) usando Redis
- [ ] T032 [US2] Adicionar suporte a opções de ordenação (preco_asc, preco_desc, mais_recentes) e documentar no OpenAPI
- [ ] T033 [P] [US2] Adicionar testes de integração para paginação e ordenação `tests/Feature/ImovelPaginationTest.php`

---

## Fase 5: User Story 3 - Captura de Leads (Prioridade: P1)

**Objetivo**: Formulário público para leads vinculado ao imóvel e painel administrativo de leads

**Teste Independente**: Visitante envia interesse; lead aparece no painel do corretor.

- [ ] T034 [P] [US3] Criar migration `database/migrations/xxxx_create_leads_table.php` e o modelo `app/Models/Lead.php`
- [ ] T035 [US3] Implementar `app/Http/Controllers/Public/LeadController.php` endpoint `POST /api/imoveis/{id}/lead`
- [ ] T036 [US3] Adicionar controller admin `app/Http/Controllers/Admin/LeadController.php` e views admin `resources/views/admin/leads/index.blade.php`
- [ ] T037 [US3] Implementar `app/Http/Requests/LeadRequest.php` e validação de armazenamento
- [ ] T038 [US3] Adicionar relação entre `Lead` e `Imovel` e filtros admin por status
- [ ] T039 [P] [US3] Adicionar testes `tests/Feature/LeadSubmissionTest.php` e `tests/Feature/AdminLeadListTest.php`
- [ ] T040 [US3] Adicionar placeholder de notificações `app/Notifications/NewLeadNotification.php` (sem integração externa)
- [ ] T041 [P] [US3] Garantir que criação de lead é gravada no BD e visível no admin em <=5s (adicionar teste de integração)

---

## Fase 6: User Story 4 - Agendamento de Visitas (Prioridade: P2)

**Objetivo**: Solicitar visitas; corretor confirmar/reagendar/cancelar

**Teste Independente**: Visitante solicita data/horário e corretor atualiza status.

- [ ] T042 [P] [US4] Criar migration `database/migrations/xxxx_create_visitas_table.php` e modelo `app/Models/Visita.php`
- [ ] T043 [US4] Implementar `app/Http/Controllers/Public/VisitaController.php` endpoint `POST /api/imoveis/{id}/visita`
- [ ] T044 [US4] Adicionar controller admin `app/Http/Controllers/Admin/VisitaController.php` e views admin para agenda
- [ ] T045 [US4] Implementar `app/Http/Requests/VisitaRequest.php` com verificação básica de conflito (mesmo imóvel, mesma data/hora)
- [ ] T046 [US4] Adicionar testes `tests/Feature/VisitaRequestTest.php` e `tests/Feature/AdminVisitaWorkflowTest.php`
- [ ] T047 [US4] Adicionar helper de visualização de calendário `resources/views/admin/visitas/calendar.blade.php` (lista simples por data)
- [ ] T048 [US4] Adicionar placeholder de job em background para lembretes `app/Jobs/SendVisitReminderJob.php` (opcional)

---

## Fase 7: User Story 5 - Controle de Status do Imóvel com Histórico (Prioridade: P2)

**Objetivo**: Registrar histórico de mudanças de status do imóvel

**Teste Independente**: Corretor altera status; `StatusHistory` registra a mudança.

- [ ] T049 [P] [US5] Criar migration `database/migrations/xxxx_create_status_histories_table.php` e modelo `app/Models/StatusHistory.php`
- [ ] T050 [US5] Implementar serviço `app/Services/StatusHistoryService.php` que registre alterações
- [ ] T051 [US5] Integrar lógica de mudança de status no `ImovelService` para chamar `StatusHistoryService` ao atualizar
- [ ] T052 [US5] Adicionar UI admin `resources/views/admin/imoveis/status_history.blade.php`
- [ ] T053 [US5] Adicionar testes `tests/Feature/StatusHistoryTest.php`

---

## Fase 8: Polimento & Preocupações Transversais

- [ ] T054 [P] Atualizar docs OpenAPI para todos os endpoints alterados (`/docs` via l5-swagger)
- [ ] T055 Adicionar testes smoke end-to-end (`tests/Smoke/`) cobrindo fluxos principais (create+publish+search+lead)
- [ ] T056 [P] Adicionar seeders de demo `database/seeders/DemoSeeder.php`
- [ ] T057 Tarefa de revisão de segurança (validar uploads, autenticação, inputs)
- [ ] T058 Verificação básica de performance para endpoint de listagem (script de benchmark em `scripts/`)
- [ ] T059 [P] Atualizar `quickstart.md` com comandos compose exatos e passos de verificação

---

## Dependências & Ordem de Execução

- Fase 1 (Configuração) → Fase 2 (Fundacional) → Fase 3+ (User Stories)
- Priorizar stories P1 (US1, US2, US3) após conclusão do Fundacional
- Tarefas marcadas [P] podem ser executadas em paralelo por diferentes desenvolvedores

## Oportunidades de Paralelismo

- Tarefas de setup: T003, T004, T005 podem rodar em paralelo
- Fundacional: T009, T011, T013 marcadas [P]
- Dentro do US1: tarefas de migrations de modelo & fotos (T014, T015) são paralelizáveis
- Testes para histórias diferentes podem ser escritos em paralelo

## Critérios de Teste Independentes (por história)

- US1: Admin consegue criar/publicar um `Imovel` com fotos e vê-lo na listagem pública
- US2: `GET /api/imoveis` público retorna apenas resultados publicados & disponíveis que batem com os filtros
- US3: `POST /api/imoveis/{id}/lead` cria lead vinculado ao imóvel e visível no admin
- US4: `POST /api/imoveis/{id}/visita` cria visita e o admin pode confirmar/reagendar/cancelar
- US5: Alterar status do imóvel cria registro em `StatusHistory` com valores anterior/novo

## Escopo MVP Sugerido

- Mínimo: Completar Fase 1 + Fase 2 + Fase 3 (US1) e listagem pública básica (US2 filtros mínimos) — entregue como demo de MVP.

## Validação de Formato

- Todas as tarefas seguem o formato de checklist: `- [ ] T### [P?] [US?] Descrição com caminho de arquivo`

---

**Gerado por**: speckit.tasks
