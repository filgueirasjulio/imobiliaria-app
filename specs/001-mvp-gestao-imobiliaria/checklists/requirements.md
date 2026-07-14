 # Requisitos e Checklist: MVP Gestão Imobiliária

 **Baseado em**: specs/001-mvp-gestao-imobiliaria/spec.md
**Gerado em**: 2026-07-14

## Resumo

Requisitos extraídos diretamente da especificação do MVP: cadastro e gestão de imóveis
(CRUD), vitrine pública com busca e filtros, captura e gestão de leads, agendamento de visitas,
controle de status com histórico. Uploads devem usar MinIO em ambiente Docker.

## Requisitos Funcionais (extraídos)

- **FR-001**: CRUD de Imóveis — campos: título, descrição, tipo, finalidade, endereço, valor,
	área, quartos, banheiros, vagas, fotos.
- **FR-002**: Marcar imóvel como publicado/destaque ou rascunho.
- **FR-003**: Exibir apenas imóveis publicados e com status considerado "disponível" na vitrine pública.
- **FR-004**: Busca pública com filtros: tipo, finalidade, faixa de valor, localização (cidade/bairro),
	número de quartos.
- **FR-005**: Formulário público para envio de interesse (lead) vinculado a imóvel ou geral
	(nome, contato, mensagem).
- **FR-006**: Painel administrativo de leads: listar, alterar status (novo, em contato, convertido, perdido)
	e adicionar notas.
- **FR-007**: Agendamento de visitas: visitantes solicitam data/horário vinculados a lead e imóvel; corretor
	confirma/reagenda/cancela.
- **FR-008**: Histórico de status do imóvel: registrar cada mudança (status anterior, novo, data/hora, observação).
- **FR-009**: Migrations obrigatórias; seeders/factories para dados de teste.
- **FR-010**: Uploads de imagens utilizando disk S3 (MinIO) em Docker.

## Requisitos Não-Funcionais / Operacionais

- Plataforma: rodar via `base/docker-compose.yml` com PostgreSQL, Redis, MinIO.
- Lógica de visibilidade e buscas deve ser eficiente e paginada.
- Validações de upload (formatos, tamanho) a definir (Q3).

## Casos de Uso / Aceitação (mapeados por User Story)

- US1 (Gestão de Imóveis): corretor cadastra/edita/remove imóvel; quando publicado, aparece na vitrine.
	- Aceitação: criar imóvel com fotos e publicar; ver imediatamente na vitrine (SC-002).

- US2 (Busca Pública): visitante filtra por tipo/finalidade/faixa/locação/quartos.
	- Aceitação: filtros retornam apenas imóveis públicos e disponíveis; interface de paginação/ordenação
		depende de Q2.

- US3 (Leads): visitante envia interesse; corretor visualiza e atualiza status.
	- Aceitação: lead vinculado ao imóvel aparece no painel administrativo em <=5s (SC-004).

- US4 (Visitas): visitante solicita visita; corretor gerencia agenda.
	- Aceitação: visitas dos próximos 7 dias visíveis; confirmar/reagendar sem conflito (SC-005) — regras de
		conflito dependem de Q5.

- US5 (Status): corretor altera status; histórico é salvo e consultável.
	- Aceitação: alterações geram entradas no `StatusHistory` com todos os campos obrigatórios.

## Entidades e Campos Principais (extraídos)

- `Imovel`:
	- `id`, `titulo`, `descricao`, `tipo`, `finalidade`, `endereco` (logradouro, numero, bairro, cidade, estado, cep),
		`valor`, `area`, `quartos`, `banheiros`, `vagas`, `fotos` (array), `status`, `publicado` (bool), `destaque` (bool),
		`created_at`, `updated_at`.

- `Lead`:
	- `id`, `nome`, `contato` (tel/email), `mensagem`, `imovel_id` (nullable), `status`, `notas` (array), `created_at`.

- `Visita`:
	- `id`, `lead_id`, `imovel_id`, `data_hora_preferida`, `status` (solicitada/confirmada/reagendada/cancelada), `observacoes`.

- `StatusHistory`:
	- `id`, `imovel_id`, `status_anterior`, `status_novo`, `observacao`, `alterado_em`, `alterado_por` (user_id).

- `User` (Corretor): `id`, `nome`, `email`, `senha_hash`, `created_at`.

## Edge Cases e Validações Relevantes

- Upload de fotos inválidas ou muito grandes: validação e mensagens claras (Q3 define limites).
- Endereço incompleto: bloquear salvamento ou requerer campos mínimos.
- Conflito de agendamento: regra simples (mesmo imóvel, mesmo horário) atualmente; detalhar Q5 para refinamento.

## Critérios de Sucesso (mapa para requisitos)

- **SC-001** (cadastro < 5min) → FR-001
- **SC-002** (publicação imediata <5s) → FR-002, FR-003
- **SC-003** (filtragem em <=3 interações) → FR-004
- **SC-004** (lead aparece <=5s) → FR-005, FR-006
- **SC-005** (agenda 7 dias visível e sem conflito) → FR-007

## Aberturas / Itens que Precisam de Esclarecimento (NEEDS CLARIFICATION)

- Q1: Autenticação de corretores — SSO externo ou implementar login/registro no MVP?
- Q2: Paginação e ordenação padrão para vitrine pública (page size, sort default)?
- Q3: Limite de fotos por imóvel, formatos e tamanho máximo; geração de thumbnails?
- Q4: Quais valores de `status` são considerados 'disponível' para exibição pública?
- Q5: Regras de conflito e duração de visita, janela horária e fuso horário.

## Checklist de Prontidão (para /speckit.plan)

- [ ] Todas as questões Q1–Q5 respondidas
- [ ] Migrations e modelos básicos definidos
- [ ] Endpoints principais esboçados (CRUD imóvel, busca pública, leads, visitas, histórico)
- [ ] Processo de upload (MinIO) especificado com limites (Q3)
- [ ] Seeders/factories mínimos criados para dados de demonstração

---

**Gerado por**: speckit.specify — versão automática do checklist baseada em `spec.md`
