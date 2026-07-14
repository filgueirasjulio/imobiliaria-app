# Feature Specification: MVP Gestão Imobiliária

**Feature Branch**: `001-mvp-gestao-imobiliaria`

**Created**: 2026-07-14

**Status**: Draft

**Input**: Construir um MVP de sistema de gestão imobiliária, de uso interno para uma imobiliária, com uma vitrine pública de imóveis.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Gestão de Imóveis (Priority: P1)
Como corretor (administrador), quero cadastrar, editar, visualizar e remover imóveis para manter o catálogo atualizado.

**Why this priority**: Core value — sem o catálogo o produto não existe.

**Independent Test**: Um corretor autenticado cria um imóvel completo (título, descrição, tipo, finalidade, endereço, valor, área, quartos, banheiros, vagas, fotos) e o vê listado na interface administrativa; quando marcado como publicado, aparece na vitrine pública.

**Acceptance Scenarios**:
1. **Given** corretor autenticado, **When** preenche formulário completo e submete, **Then** o imóvel é salvo e mostrado como rascunho ou publicado conforme seleção.
2. **Given** imóvel publicado, **When** corretor altera dados e salva, **Then** alterações refletem imediatamente na vitrine pública.
3. **Given** imóvel publicado, **When** corretor marca como rascunho, **Then** imóvel deixa de aparecer na vitrine pública.

---

### User Story 2 - Busca e Filtro Público (Priority: P1)
Como visitante público, quero buscar e filtrar imóveis por tipo, finalidade, faixa de valor, localização e número de quartos para encontrar opções relevantes.

**Independent Test**: Visitante aplica filtros e obtém resultados contendo apenas imóveis publicados e com status disponível.

**Acceptance Scenarios**:
1. **Given** vitrine pública, **When** visitante aplica filtro por tipo e faixa de preço, **Then** a lista mostra apenas imóveis que atendem aos filtros.
2. **Given** imóvel com várias fotos, **When** visitante abre a página de detalhes, **Then** todas as fotos e informações aparecem corretamente.

NEEDS CLARIFICATION: Q2 — Paginação/Ordenação padrão (tamanho da página, ordenação padrão: relevância/preço/mais recentes)?

---

### User Story 3 - Captura de Leads (Priority: P1)
Como visitante, quero manifestar interesse em um imóvel (nome, contato, mensagem) para que a imobiliária me contate; como corretor, quero visualizar e gerenciar leads.

**Independent Test**: Um visitante envia interesse e o lead aparece imediatamente na lista administrativa com vínculo ao imóvel.

**Acceptance Scenarios**:
1. **Given** página de detalhe do imóvel, **When** visitante preenche formulário de interesse, **Then** lead é criado e vinculado ao imóvel.
2. **Given** lista de leads, **When** corretor altera status do lead, **Then** o status é persistido e visível na interface.

---

### User Story 4 - Agendamento de Visitas (Priority: P2)
Como visitante, quero solicitar uma visita informando data/horário; como corretor, quero confirmar, reagendar ou cancelar visitas e ver agenda.

**Independent Test**: Visitante solicita visita; corretor vê a solicitação e altera status (confirmado/reagendado/cancelado).

**Acceptance Scenarios**:
1. **Given** formulário de agendamento, **When** visitante solicita data/horário, **Then** visita é criada associada ao lead e imóvel.
2. **Given** agenda do corretor, **When** corretor confirma visita, **Then** status muda para confirmado.

NEEDS CLARIFICATION: Q5 — Regra de conflito/duração de visita padrão (minutos), janela horária válida (horário comercial) e política de fuso horário para solicitações?

---

### User Story 5 - Controle de Status do Imóvel com Histórico (Priority: P2)
Como corretor, quero atualizar status do imóvel (disponível, reservado, alugado, vendido) e consultar histórico de mudanças.

**Independent Test**: Corretor altera status; histórico registra mudança com timestamps e observação opcional.

**Acceptance Scenarios**:
1. **Given** imóvel, **When** corretor altera status, **Then** nova entrada é adicionada ao histórico com status anterior, novo status, data/hora e observação.

## Edge Cases

- Upload de fotos falha por arquivo inválido ou tamanho excedido — mostrar mensagem clara e permitir reenvio.
- Dados de endereço incompletos — validação por Form Request.
- Conflito de agendamento — sistema deve sinalizar sobre possíveis conflitos; regras de conflito serão simples (mesmo imóvel, mesmo horário) neste MVP.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Sistema MUST permitir CRUD completo de imóveis (título, descrição, tipo, finalidade, endereço, valor, área, quartos, banheiros, vagas, fotos).
- **FR-002**: Sistema MUST permitir marcar imóvel como publicado/destaque ou rascunho.
- **FR-003**: Sistema MUST exibir apenas imóveis publicados e com status "disponível" na vitrine pública.
- **FR-004**: Sistema MUST fornecer busca pública com filtros: tipo, finalidade, faixa de valor, localização (cidade/bairro) e número de quartos.
- **FR-005**: Sistema MUST permitir visitante enviar lead vinculado a imóvel ou geral (nome, contato, mensagem).
- **FR-006**: Sistema MUST listar leads para corretores, permitir alteração de status (novo, em contato, convertido, perdido) e adicionar notas.
- **FR-007**: Sistema MUST permitir solicitar visitas vinculadas a lead e imóvel; corretor pode confirmar/reagendar/cancelar.
- **FR-008**: Sistema MUST registrar histórico de status do imóvel em cada mudança (anterior, novo, data/hora, observação).
- **FR-009**: Todas alterações de schema via migrations; seeders/factories para dados de teste.
- **FR-010**: Uploads de imagens MUST usar disk configurado para MinIO em ambiente Docker.

NEEDS CLARIFICATION: Q3 — Limite de fotos por imóvel, formatos permitidos, tamanho máximo por arquivo e política de geração de thumbnails/versões otimizadas?

### Key Entities

- **Imóvel**: id, título, descrição, tipo, finalidade, endereço(struct), valor, área, quartos, banheiros, vagas, fotos[], status, publicado(boolean), destaque(boolean).

NEEDS CLARIFICATION: Q4 — Definir explicitamente quais valores de `status` são considerados 'disponível' para exibição pública (ex.: disponível, reservado, etc.).

- **Lead**: id, nome, contato (telefone/email), mensagem, imóvel_id (nullable), status, notas[], criado_em.
- **Visita**: id, lead_id, imovel_id, data_hora_preferida, status (solicitada, confirmada, reagendada, cancelada), observações.
- **StatusHistory**: id, imovel_id, status_anterior, status_novo, observacao, alterado_em, alterado_por (user_id).
- **User (Corretor)**: id, nome, email, senha (hashed), papel (default único neste MVP).

## Success Criteria *(mandatory)*

### Measurable Outcomes
- **SC-001**: Corretor consegue cadastrar um imóvel completo com fotos em <= 5 minutos (em ambiente de desenvolvimento).
- **SC-002**: Imóvel publicado aparece na vitrine pública imediatamente após publicação (latência observada < 5s).
- **SC-003**: Visitante consegue filtrar e localizar um imóvel relevante com no máximo 3 interações de filtro.
- **SC-004**: Todo lead enviado aparece na lista do corretor em <= 5s e pode ser atualizado até conclusão.
- **SC-005**: Corretor consegue visualizar visitas dos próximos 7 dias e confirmar/reagendar sem conflito manual.

## Assumptions

- Sistema roda em Docker via `base/docker-compose.yml` com PostgreSQL, Redis, MinIO.
- Autenticação para corretores já provida via sistema (implementar fluxo de login/registro para corretores neste MVP se necessário).
- Não há múltiplos níveis de autorização: todo usuário autenticado tem acesso administrativo completo.
- Notificações automáticas e integrações externas são fora de escopo.

---

**SPEC_FILE_GENERATED_BY**: speckit.specify
