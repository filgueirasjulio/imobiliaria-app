# Implementation Plan: MVP Gestão Imobiliária

**Branch**: `001-mvp-gestao-imobiliaria` | **Date**: 2026-07-14 | **Spec**: specs/001-mvp-gestao-imobiliaria/spec.md

## Summary

Construir um MVP monolítico (Laravel) com painel administrativo para corretores e uma vitrine pública de imóveis. Entregas principais: CRUD de imóveis com fotos, busca pública com filtros e paginação, captura e gestão de leads, agendamento de visitas, controle de status com histórico. Infraestrutura: Docker Compose (`base/`) com PostgreSQL, Redis e MinIO.

## Technical Context

**Language/Version**: PHP 8.1+ (Laravel 10/11 — ajustar conforme projeto)

**Primary Dependencies**: Laravel, Eloquent, Redis, PostgreSQL, MinIO (S3-compatible), Laravel Breeze/Jetstream (auth scaffolding), l5-swagger (OpenAPI), PHPUnit/Pest

**Storage**: PostgreSQL (primary), MinIO for imagens (S3 driver), Redis for cache/queues/sessions

**Testing**: PHPUnit (ou Pest) para Unit e Feature tests

**Target Platform**: Linux Docker host (development reproducível via `docker-compose up`)

**Project Type**: Monolithic web application (backend + Blade frontend)

**Performance Goals**: respostas de vitrine <200ms para queries simples em ambiente dev (provisório), paginação com índices apropriados

**Constraints**: uso obrigatório de Docker Compose em `base/`; imagens armazenadas em MinIO; migrations para schema

**Scale/Scope**: MVP para uso interno (10-50 corretores), catálogo inicial até 10k imóveis (projeção)

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

Conformidade com `.specify/memory/constitution.md` (Imobiliaria-App Constitution):

- PSR + typing: aplicável — code style checks to add in CI (php-cs-fixer / phpcs)
- Docker-first: satisfied by `base/docker-compose.yml` requirement
- Layered architecture: plan uses Repositories/Services/DTOs

Open violations / clarifications required (will be resolved in Phase 0 research):
- Q1 (Autenticação): decidir SSO externo vs Laravel auth — impacta seeds, UI, testes
- Q2 (Paginação/Ordenação): definir page size e sort defaults
- Q3 (Fotos): limites/formats/thumbnailing
- Q4 (Status visíveis): mapear quais status são públicos
- Q5 (Agendamento): regras de conflito/duração/janela horário

Constitution gate status: BLOCKED UNTIL Q1–Q5 are resolved. Phase 0 will propose decisions and document them in `research.md` to allow Phase 1 to proceed.

## Project Structure

backend/ (Laravel app in `app/` root)
- app/
- database/
- resources/views/ (Blade templates)
- routes/web.php, routes/api.php

base/
- docker-compose.yml
- docker/ (Dockerfiles)

specs/001-mvp-gestao-imobiliaria/
- plan.md (este arquivo)
- research.md (Phase 0)
- data-model.md (Phase 1)
- quickstart.md (Phase 1)
- contracts/
- tasks.md (Phase 2)

## Phase 0: Research

Goal: Resolve Q1–Q5 with pragmatic defaults for the MVP. Output: `research.md` with Decision/Rationale/Alternatives for each question.

Planned decisions (to be recorded in `research.md`):
- Q1: Implement email/password auth via Laravel Breeze with seeded admin user (Option A)
- Q2: Default pagination: 12 items per page; default sort: `published_at` desc; allow sort by price asc/desc and newest
- Q3: Limit 20 photos per imóvel; accepted formats JPG/PNG; max 5MB each; generate 800x600 and 300x200 thumbnails via queued job
- Q4: Publicly visible status: only `disponível` (exclude `reservado`, `alugado`, `vendido`)
- Q5: Visit duration default 60 minutes; allowed window 08:00–18:00 local timezone; conflict: overlapping same imóvel slots blocked; confirmation locks slot

## Phase 1: Design & Contracts

Prerequisite: research.md complete and Q1–Q5 decisions applied.

1. Data model (`data-model.md`) covering `Imovel`, `Lead`, `Visita`, `StatusHistory`, `User` and media metadata
2. API contract for public endpoints (search, detail, lead submit) in `contracts/public-api.md`
3. Quickstart (`quickstart.md`) with `docker-compose up`, migrations, seeders, and default admin credentials

## Complexity Tracking

No major constitution violations anticipated after Phase 0 decisions. If auth is delegated to external SSO (Q1 alternative), complexity increases and requires integration tasks.

## Next Steps / Tasks (high level)

1. Phase 0 research — produce `research.md` and finalize Q1–Q5 decisions
2. Create data-model.md and contracts/public-api.md
3. Implement foundational infra: Docker Compose verification, migrations, storage disk for MinIO
4. Implement auth scaffolding and seed admin user
5. Implement Imovel CRUD, media upload, background image processing
6. Implement public search endpoints and frontend views
7. Implement leads, visits, status history
8. Tests: unit tests for Services/Repositories + feature tests for main flows

***


