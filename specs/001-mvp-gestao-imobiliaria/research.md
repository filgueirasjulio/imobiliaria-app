# research.md — MVP Gestão Imobiliária (Phase 0)

Decisions to resolve SPEC clarifications (Q1–Q5). For each question: Decision, Rationale, Alternatives considered.

## Q1 — Autenticação de corretores
Decision: Implementar autenticação email/senha com Laravel Breeze (ou Jetstream) e um seeder que cria um usuário admin inicial.

Rationale: Mantém o MVP autônomo, reduz dependências externas e facilita testes e validação inicial. Laravel Breeze fornece scaffolding leve e integrado.

Alternatives:
- SSO externo: evita armazenar credenciais, mas exige integração e configuração externa (maior custo inicial).
- Seed-only (sem UI): criar apenas usuário seed e pular UI de registro (menos esforço, porém menos realista para testes de UX).

## Q2 — Paginação e ordenação padrão
Decision: Página padrão `pageSize = 12`; ordenação padrão `published_at desc` (mais recentes primeiro). Opções de ordenação disponíveis: `price_asc`, `price_desc`, `newest`.

Rationale: 12 é um número razoável para grid de vitrine; `published_at desc` prioriza novos anúncios. Permitir ordenação por preço é requisito comum de usuários.

Alternatives:
- pageSize 20; ou fornecer ajuste por usuário — adiar por MVP.

## Q3 — Fotos: limites e processamento
Decision: Limite de 20 fotos por imóvel; formatos permitidos: JPG/JPEG/PNG; tamanho máximo por arquivo: 5 MB. Gerar automaticamente duas versões: `large` (800x600) e `thumb` (300x200) via job em fila (Redis/queue).

Rationale: 20 fotos cobre necessidade de detalhamento sem impactar storage excessivo; 5MB é um trade-off entre qualidade e upload; thumbnails otimizam vitrine.

Alternatives:
- Suportar WebP (boa compressão) — considerar suporte futuro.

## Q4 — Status públicos
Decision: Apenas imóveis com `status = 'disponivel'` e `publicado = true` aparecem na vitrine pública. Status como `reservado`, `alugado`, `vendido` não são exibidos.

Rationale: Simples regra de negócio, evita confusão do visitante e simplifica filtros.

Alternatives:
- Exibir `reservado` com badge — preferir mais tarde após feedback.

## Q5 — Agendamento de visitas
Decision: Duração padrão 60 minutos; janela válida 08:00–18:00 (horário local do imóvel); conflito definido como intersecção temporal com mesma propriedade; ao confirmar, bloquear o intervalo.

Rationale: Simples e suficiente para MVP; evita regras complexas de disponibilidade por corretor.

Alternatives:
- Duração variável por imóvel/serviço; considerar mais tarde.

## Outcome
All Q1–Q5 decisions captured here will be used to:
- Atualizar `spec.md` (marcar resolvido) — optional
- Informar `data-model.md`, `contracts/public-api.md` e `quickstart.md`

