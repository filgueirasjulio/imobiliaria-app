# data-model.md — MVP Gestão Imobiliária

## Entities

### Imovel
- id: bigint (PK)
- titulo: string (255)
- descricao: text
- tipo: enum (casa, apartamento, terreno, comercial, outros)
- finalidade: enum (venda, aluguel)
- endereco: jsonb {logradouro, numero, complemento, bairro, cidade, estado, cep, lat, lng}
- valor: decimal(12,2)
- area: decimal(8,2) nullable
- quartos: integer nullable
- banheiros: integer nullable
- vagas: integer nullable
- publicado: boolean default false
- destaque: boolean default false
- status: enum (disponivel, reservado, alugado, vendido)
- published_at: timestamp nullable
- created_at, updated_at

### ImovelFoto (media metadata)
- id: bigint
- imovel_id: bigint FK
- original_url: string
- large_url: string
- thumb_url: string
- width: integer
- height: integer
- size_bytes: integer
- mime_type: string
- position: integer
- created_at

### Lead
- id
- nome
- contato: json {email, telefone}
- mensagem: text
- imovel_id: bigint nullable
- status: enum (novo, em_contato, convertido, perdido)
- notas: jsonb array
- created_at

### Visita
- id
- lead_id
- imovel_id
- data_hora_preferida: timestamp
- duracao_minutos: integer default 60
- status: enum (solicitada, confirmada, reagendada, cancelada)
- observacoes: text
- created_at

### StatusHistory
- id
- imovel_id
- status_anterior
- status_novo
- observacao
- alterado_em
- alterado_por (user_id)

### User (Corretor)
- id
- nome
- email (unique)
- senha_hash
- created_at

## Relationships
- Imovel hasMany ImovelFoto
- Imovel hasMany Visita
- Imovel hasMany StatusHistory
- Lead belongsTo Imovel (nullable)
- Visita belongsTo Lead, belongsTo Imovel

## Validation Rules (high level)
- titulo, tipo, finalidade, endereco, valor — required for published imóveis
- fotos: max 20, mime types jpg/png, max size 5MB each
- visitas: data_hora_preferida in allowed window (08:00-18:00), duracao default 60

