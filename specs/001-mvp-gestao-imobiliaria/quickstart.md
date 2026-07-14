# quickstart.md — MVP Gestão Imobiliária

Prerequisites: Docker & Docker Compose installed.

1. Copiar `.env.example` para `.env` e ajustar variáveis (Postgres, MinIO, Redis). Exemplo mínimo em desenvolvimento:

```bash
cp .env.example .env
# ajustar DATABASE_URL, MINIO_*, REDIS_URL conforme necessário
```

2. Subir a stack:

```bash
docker-compose -f base/docker-compose.yml up -d --build
```

3. Executar migrations e seeders (dentro do container php/app):

```bash
# exemplo: usar composer exec ou docker exec no container app
docker compose exec app php artisan migrate --seed
```

4. Gerar documentação OpenAPI (se configurado):

```bash
docker compose exec app php artisan l5-swagger:generate
```

5. Acessar:
- Painel administrativo: `http://localhost:8000/admin` (credenciais do seeder)
- Vitrine pública: `http://localhost:8000/`

6. Testes rápidos:

```bash
docker compose exec app ./vendor/bin/phpunit --testsuite=Feature
```

