# contracts/public-api.md

Resumo dos endpoints públicos (MVP)

## GET /api/imoveis
- Query params: `page`, `pageSize`, `tipo`, `finalidade`, `min_price`, `max_price`, `cidade`, `bairro`, `quartos`, `sort`
- Response: paginated list of public imóveis (only `publicado = true` and `status = 'disponivel'`)

## GET /api/imoveis/{id}
- Response: full details of imóvel including `fotos` metadata

## POST /api/imoveis/{id}/leads
- Body: `{ "nome": string, "contato": {"email": string, "telefone": string}, "mensagem": string }`
- Creates a lead linked to the imóvel; returns 201 with lead id

## POST /api/leads/general
- Body: `{ "nome", "contato", "mensagem" }` — general contact not linked to imóvel

## POST /api/imoveis/{id}/visitas
- Body: `{ "nome", "contato": {...}, "data_hora_preferida": ISO8601 }` — creates a visita request linked to imóvel and lead

Notes:
- Auth required for admin endpoints (not in this public contract).
- Pagination defaults and sorting per `research.md` (pageSize=12, sort=published_at desc)
