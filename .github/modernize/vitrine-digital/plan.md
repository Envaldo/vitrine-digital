# Plano de implementação — Vitrine Digital

## Resumo

Construir a primeira versão da Vitrine Digital sobre o starter kit Laravel 13 + React/TSX + Inertia já existente. O morador pesquisará e contactará anunciantes sem conta; o comerciante gerirá uma única página e os seus produtos, serviços e disponibilidade; o administrador moderará a plataforma; o master terá controlo global, incluindo localidades, planos, preços e estatísticas gráficas.

Decisão para esta versão:

- Uma página comercial entra em estado pendente após o registo e só fica pública depois de aprovação de um administrador ou master.
- O administrador não recebe página de negócio própria.
- O master herda todas as funções do administrador e inclui gestão de administradores, localidades, planos, preços e estatísticas globais com gráficos.
- A busca será feita por texto livre, termos-chave, sinónimos e localização escolhida.

## Contexto técnico

- Backend: Laravel 13, PHP 8.3, SQLite em desenvolvimento e MySQL em produção.
- Frontend: React 19 com Inertia 3. O projecto actual usa JSX em parte do repositório e TSX no dashboard, mas esta implementação pode manter JSX nas novas páginas para seguir a convenção funcional solicitada.
- Autenticação: Laravel Fortify já instalado.
- UI: componentes Radix/shadcn existentes em `resources/js/components/ui`.
- Rotas: Ziggy/Wayfinder gerado pelo projecto.
- Armazenamento de imagens: disco privado ou público conforme a visibilidade. Fotografias públicas podem ser guardadas em disco público; documentos privados não são necessários nesta versão.
- Dados geográficos: manter no primeiro momento cidades/localidades como texto normalizado e coordenadas opcionais. Melhorar o ranking geográfico em uma fase posterior, quando houver dados reais suficientes.

## Constitution Check

- Toda a autorização será feita no backend, com políticas e middleware.
- Toda a entrada será validada com Form Requests.
- A separação seguirá Controller → Action → Model/Policy → Resource.
- As listagens crescerem usarão paginação.
- O frontend não receberá modelos completos nem campos sensíveis.
- Operações que alteram vários registos relacionadas serão realizadas com transacções.
- As páginas Inertia terão estados vazio, erro, sucesso e processamento.
- Os comandos existentes de Pint, Vite Plus e testes serão usados antes da conclusão.

## Applied Guidelines

Não existe um conjunto local de guidelines Laravel/React aplicável neste repositório. Os padrões existentes do starter e as regras deste plano serão usados:

- Reutilizar componentes de `resources/js/components/ui`.
- Usar `useForm`, `Link` e `router` do Inertia.
- Usar Eloquent, migrations reversíveis, policies e Form Requests.
- Evitar N+1 com `with()` e paginar tabelas que possam crescer.

## Implementation Steps

### 1. [Cross-cutting] Fundação de papéis e dados

Mapeia: REQ-001, REQ-002, REQ-003, REQ-004.

1.1 Criar enum ou coluna de papel em `users`, com `resident`, `merchant`, `administrator` e `master`. O morador não terá conta nesta versão.

1.2 Criar migrações para localidade, negócio, categoria opcional de pesquisa, produto, serviço, imagem e estado de moderação.

1.3 Criar relações Eloquent, scopes de filtragem, índices de pesquisa/localização e factories usadas nos testes.

1.4 Criar `RolePolicy`, middleware ou Gates para separar permissões. Garantir que master herda administrador e que administrador não herda comerciante.

### 2. [Cross-cutting] Pesquisa e localização

Mapeia: REQ-005, REQ-006, REQ-007, REQ-008.

2.1 Criar a pesquisa pública por texto livre em uma Action dedicada.

2.2 Normalizar texto, pesquisar nome, descrição, produtos, serviços e sinónimos mínimos antes de implementar pesquisa externa.

2.3 Filtrar por localidade escolhida e ordenar por proximidade configurada. Os anúncios pendentes ou suspensos não aparecem.

2.4 Implementar paginação e estados de resultados vazios.

### 3. [G1] Página pública do anunciante

Mapeia: REQ-008, REQ-009, REQ-010.

3.1 Criar página pública com nome, fotografias, descrição, preços, localização, telefone e ligação segura ao WhatsApp.

3.2 Validar o número de telefone e gerar o URL de WhatsApp no backend.

3.3 Mostrar estado aberto, fechado ou temporariamente indisponível.

### 4. [G2] Conta e página do comerciante

Mapeia: REQ-011, REQ-012, REQ-013, REQ-014.

4.1 Criar registo comercial com nome, e-mail, palavra-passe e verificação de e-mail.

4.2 Criar o formulário dedicado de criação/edição da página do negócio.

4.3 Criar gestão de produtos e serviços com criação, edição e remoção.

4.4 Criar atualização de disponibilidade pelo próprio comerciante.

4.5 Criar página interna pendente até aprovação administrativa.

### 5. [G3] Moderação e destaques

Mapeia: REQ-015, REQ-016, REQ-017.

5.1 Criar fila de páginas pendentes para administrador/master.

5.2 Implementar aprovar, suspender e reactivar comerciantes, com política e motivo registado.

5.3 Criar planos e contratação de destaque pelo comerciante.

5.4 Criar aprovações de destaque pelo administrador/master.

5.5 Impedir que um comerciante altere estado de moderação ou de destaque directamente.

### 6. [G4] Administração global do master

Mapeia: REQ-018, REQ-019, REQ-020, REQ-021.

6.1 Criar gestão de contas administradoras e impedir que administrador veja ou execute acções master.

6.2 Criar gestão de localidades sem centralidades obrigatórias.

6.3 Criar gestão de planos e preços pelo master.

6.4 Criar estatísticas globais com gráficos para:
   - comerciantes por estado;
   - páginas novas e aprovadas;
   - destaques activos e pendentes;
   - planos vendidos e receita configurada;
   - utilização por localidade;
   - contactos por WhatsApp;
   - suspensões e actividade de moderação.

6.5 Separar o painel master do dashboard genérico existente.

### 7. [Cross-cutting] Qualidade e integração

Mapeia: todos os REQ.

7.1 Criar testes Pest para rotas públicas, autorização, validação, moderação e isolamento entre utilizadores.

7.2 Executar migrações, Pint, análise PHP, `npm run check`, `npm run types:check` e build.

7.3 Aplicar estados de loading, vazio, erro e sucesso nas páginas Inertia.

7.4 Fazer revisão de segurança de IDOR, uploads e exposição de dados.

## Estrutura do projecto

Adicionar módulos sem criar estrutura paralela:

```text
app/
  Actions/
  Http/
    Controllers/
    Requests/
  Models/
  Policies/
database/
  migrations/
resources/
  js/
    components/
    layouts/
    pages/
      public/
      search/
      merchants/
      moderation/
      admin/
      master/
tests/
routes/
```

## Tarefas

### Fase 1 — Setup e fundação

- [ ] T001 [G1] [Plan:1.1] Criar migração para o papel do utilizador em `database/migrations/` e atualizar `app/Models/User.php`.
- [ ] T002 [G1] [Plan:1.2] Criar migração para localidades em `database/migrations/`.
- [ ] T003 [G1] [Plan:1.2] Criar migração para negócios e estados de publicação em `database/migrations/`.
- [ ] T004 [G1] [Plan:1.2] Criar migrações para produtos, serviços e fotografias em `database/migrations/`.
- [ ] T005 [G1] [Plan:1.3] Criar os modelos Eloquent e relações em `app/Models/`.
- [ ] T006 [G1] [Plan:1.4] Criar políticas e regras de papel em `app/Policies/` e `app/Providers/AppServiceProvider.php`.
- [ ] T007 [G1] [P] [Plan:1.3] Criar factories para utilizadores, localidades e negócios em `database/factories/`.

### Fase 2 — Pesquisa e páginas públicas

- [ ] T008 [G1] [US1] [Plan:2.1,2.2] Criar `SearchListingsAction` em `app/Actions/`.
- [ ] T009 [G1] [US1] [Plan:2.3] Criar `SearchListingRequest` em `app/Http/Requests/`.
- [ ] T010 [G1] [US1] [Plan:2.3] Criar controlador público e rotas em `app/Http/Controllers/` e `routes/web.php`.
- [ ] T011 [G1] [P] [US1] [Plan:2.4] Criar componentes de busca e filtros em `resources/js/pages/search/`.
- [ ] T012 [G1] [P] [US1] [Plan:2.4] Criar componentes de resultados vazios e paginação em `resources/js/components/`.
- [ ] T013 [G1] [US2] [Plan:3.1,3.2] Criar `ListingController` público em `app/Http/Controllers/`.
- [ ] T014 [G1] [US2] [Plan:3.1,3.3] Criar página pública do anunciante em `resources/js/pages/public/`.
- [ ] T015 [G1] [US2] [Plan:3.2] Criar geração segura do URL WhatsApp em `app/Actions/`.

### Fase 3 — Conta e gestão do comerciante

- [ ] T016 [G2] [US3] [Plan:4.1] Adicionar campos comerciais e estados ao modelo de utilizador ou perfil em `app/Models/`.
- [ ] T017 [G2] [US3] [Plan:4.1] Criar `MerchantRegistrationRequest` em `app/Http/Requests/`.
- [ ] T018 [G2] [US3] [Plan:4.1] Criar fluxo de registo pendente em `app/Actions/` e `app/Http/Controllers/`.
- [ ] T019 [G2] [US3] [Plan:4.2] Criar páginas `create.jsx` e `edit.jsx` em `resources/js/pages/merchants/`.
- [ ] T020 [G2] [US3] [Plan:4.2] Criar formulário partilhado do negócio em `resources/js/pages/merchants/components/`.
- [ ] T021 [G2] [US4] [Plan:4.3] Criar gestão de produtos em `app/Actions/`, `app/Http/Controllers/` e `resources/js/pages/merchants/`.
- [ ] T022 [G2] [US4] [Plan:4.3] Criar gestão de serviços em `app/Actions/`, `app/Http/Controllers/` e `resources/js/pages/merchants/`.
- [ ] T023 [G2] [US4] [Plan:4.4] Criar atualização de disponibilidade em `app/Actions/` e `resources/js/pages/merchants/`.
- [ ] T024 [G2] [US4] [Plan:4.5] Criar recurso Inertia que omite dados privados e apenas expõe o estado necessário.

### Fase 4 — Moderação e destaques

- [ ] T025 [G3] [US5] [Plan:5.1] Criar fila paginada de páginas pendentes em `app/Http/Controllers/` e `resources/js/pages/moderation/`.
- [ ] T026 [G3] [US5] [Plan:5.2] Criar políticas e Actions de aprovar, suspender e reactivar em `app/Policies/` e `app/Actions/`.
- [ ] T027 [G3] [US5] [Plan:5.2] Criar motivo de moderação e histórico de alterações em uma migração e modelo próprios.
- [ ] T028 [G3] [US6] [Plan:5.3] Criar modelos e migrações de planos e contratos de destaque em `app/Models/` e `database/migrations/`.
- [ ] T029 [G3] [US6] [Plan:5.3] Criar contratação de destaque pelo comerciante em `app/Actions/` e `app/Http/Controllers/`.
- [ ] T030 [G3] [US6] [Plan:5.4] Criar aprovação/rejeição de destaque pelo administrador/master em `app/Actions/` e `resources/js/pages/moderation/`.

### Fase 5 — Administração global

- [ ] T031 [G4] [US7] [Plan:6.1] Criar migração, política e gestão de contas administradoras em `app/`, `database/migrations/` e `resources/js/pages/admin/`.
- [ ] T032 [G4] [US7] [Plan:6.2] Criar CRUD paginado de localidades em `app/`, `app/Http/Requests/` e `resources/js/pages/master/`.
- [ ] T033 [G4] [US7] [Plan:6.3] Criar CRUD de planos e preços em `app/`, `app/Http/Requests/` e `resources/js/pages/master/`.
- [ ] T034 [G4] [US7] [Plan:6.4] Criar queries agregadas e Action de estatísticas em `app/Actions/`.
- [ ] T035 [G4] [US7] [Plan:6.4] Criar componentes gráficos reutilizáveis no painel master em `resources/js/pages/master/components/`.
- [ ] T036 [G4] [US7] [Plan:6.4] Criar dashboard master com comerciantes, aprovações, destaques, planos, localidades, contactos e moderação em `resources/js/pages/master/dashboard.jsx`.
- [ ] T037 [G4] [US7] [Plan:6.5] Separar rotas, middleware e navegação master das rotas de administrador em `routes/` e `resources/js/layouts/`.

### Fase 6 — Qualidade e entrega

- [ ] T038 [Cross-cutting] [Plan:7.1] Criar testes Pest para pesquisa, publicação pendente e aprovação em `tests/Feature/`.
- [ ] T039 [Cross-cutting] [Plan:7.1] Criar testes Pest para autorização de comerciante, administrador e master em `tests/Feature/`.
- [ ] T040 [Cross-cutting] [Plan:7.1] Criar testes Pest para validação, IDOR e contactos WhatsApp em `tests/Feature/`.
- [ ] T041 [Cross-cutting] [Plan:7.2] Executar migrações SQLite em ambiente local.
- [ ] T042 [Cross-cutting] [Plan:7.2] Executar `vendor/bin/pint --parallel`, `npm run check`, `npm run types:check` e `npm run build`.
- [ ] T043 [Cross-cutting] [Plan:7.3] Rever estados vazio, erro, sucesso e processamento em todas as páginas Inertia.
- [ ] T044 [Cross-cutting] [Plan:7.4] Rever exposição de dados, uploads, IDOR e autorização em todas as rotas protegidas.

## Requirement Mapping

| REQ ID | Descrição | Plan Items | Implementation Evidence |
|--------|-----------|------------|--------------------------|
| REQ-001 | Quatro perfis separados e sem conta para morador | P1.1, P1.4 | migração de papel, User, políticas |
| REQ-002 | Master herda administrador | P1.4, P6.1 | regras de política master |
| REQ-003 | Administrador não herda comerciante e não tem negócio próprio | P1.4, P6.1 | políticas e exclusão de página no painel administrador |
| REQ-004 | Permissões validadas no servidor | P1.4, P7.4 | middleware, policies e testes de autorização |
| REQ-005 | Pesquisa em texto livre | P2.1, P2.2 | SearchListingsAction e componentes de pesquisa |
| REQ-006 | Sinónimos e palavras-chave | P2.2 | normalização e critérios de SearchListingsAction |
| REQ-007 | Escolha de localização sem limitar centralidades | P2.3, P6.2 | filtro de localidade e CRUD master |
| REQ-008 | Ordenação por proximidade da localização | P2.3 | consulta de pesquisa ordenada |
| REQ-009 | Abrir página do anunciante | P3.1 | ListingController e página pública |
| REQ-010 | Contacto por WhatsApp | P3.2 | ação de URL WhatsApp |
| REQ-011 | Estado aberto, fechado ou temporariamente indisponível | P3.3, P4.4 | campos de disponibilidade e interface |
| REQ-012 | Criar e editar página própria | P4.1, P4.2 | formulário e controlador do comerciante |
| REQ-013 | Gerir produtos e serviços próprios | P4.3 | Actions e páginas de produtos/serviços |
| REQ-014 | Actualizar disponibilidade | P4.4 | Action e interface do comerciante |
| REQ-015 | Aprovação antes da publicação | P4.5, P5.1, P5.2 | estados pendente/aprovado e fila de moderação |
| REQ-016 | Moderação de anunciantes | P5.2 | aprovar, suspender e reactivar |
| REQ-017 | Destaques e planos pagos | P5.3, P5.4, P5.5 | módulos de plano e destaque |
| REQ-018 | Administrador aprova destaques | P5.4 | política e Action de aprovação |
| REQ-019 | Master gere administradores | P6.1 | CRUD administrativo protegido |
| REQ-020 | Master gere localidades | P6.2 | CRUD de localidades |
| REQ-021 | Master vê estatísticas globais em gráficos | P6.4, P6.5 | queries agregadas e dashboard master |
