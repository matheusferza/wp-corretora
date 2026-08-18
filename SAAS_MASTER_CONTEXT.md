# SaaS Imobiliária — Master Context & Product Blueprint

**Documento vivo de contexto, arquitetura, design, prompts e decisões do projeto.**  
**Objetivo:** servir como fonte única de verdade (Single Source of Truth) para o projeto e permitir que outra IA assuma o desenvolvimento sem perder contexto.

> **Regra principal:** toda decisão relevante, alteração de arquitetura, nova tela, regra de negócio, integração, prompt usado ou problema resolvido deve ser registrada neste documento.

---

## 1. CONTEXTO DO PROJETO

Estamos construindo um **SaaS profissional para imobiliárias/corretoras**, com foco em centralizar operação comercial, imóveis, leads, clientes, corretores, agenda, atendimento e indicadores.

O projeto deve evoluir de um **protótipo visual / MVP demonstrável** para uma aplicação SaaS real, escalável e preparada para múltiplas imobiliárias (multi-tenant).

### Objetivos principais

1. Criar uma experiência visual premium e tecnológica.
2. Demonstrar claramente os benefícios para a imobiliária/corretora.
3. Transformar a operação comercial em um fluxo centralizado.
4. Reduzir tarefas manuais e perda de leads.
5. Facilitar gestão de imóveis, clientes e corretores.
6. Fornecer indicadores para tomada de decisão.
7. Criar uma base arquitetural escalável.
8. Manter o sistema altamente editável e documentado.
9. Preparar o projeto para ser continuado por outra IA ou desenvolvedor.

### Público-alvo inicial

- Imobiliárias pequenas e médias.
- Corretoras independentes.
- Gestores comerciais.
- Coordenadores de equipes.
- Corretores de imóveis.

### Propçãosta de valor

> **Uma central inteligente para transformar leads em negócios, organizar imóveis e dar ao gestor visão total da operação.**

---

# 2. DIREÇÃO VISUAL E IDENTIDADE DE MARCA

## 2.1 Posicionamento da Corretora Val

> **“Imobiliária boutique de alto padrão, com alma familiar e forte autoridade em patrimônio.”**

O site da Corretora Val **não deve parecer uma landing page de SaaS imobiliário genérico**. O SaaS/NestJS/Next.js representa a arquitetura e base tecnológica para o futuro produto multi-tenant, mas a interface pública da Corretora Val deve expressar uma identidade **imobiliária premium, editorial, patrimonial, humana e regional**, utilizando a trajetória da fundadora Valdete como autoridade e ativo de marca.

A interface deve transmitir:

- Sofisticação e Elegância
- Confiança e Transparência
- Tradição e Autoridade (Desde 1990)
- Atendimento Humano e Familiar
- Gestão Patrimonial de Excelência
- Especialização em Balneário Camboriú e Camboriú

---

## 2.2 Paleta de Cores Oficial

A marca adota tons nobres inspirados no roxo/ameixa institucional com toques de dourado e um fundo quente/editorial (off-white):

| Uso | Nome | Hexadecimal |
| :--- | :--- | :--- |
| **Roxo institucional** | Roxo profundo | `#35104F` |
| **Roxo principal** | Ameixa | `#4A1768` |
| **Roxo suave** | Lavanda / Ameixa clara | `#765184` |
| **Dourado principal** | Gold | `#B58A3A` |
| **Dourado claro** | Champagne | `#D8BD82` |
| **Fundo principal** | Off-white | `#F8F5EF` |
| **Fundo secundário** | Creme | `#F1EBE1` |
| **Branco** | Branco | `#FFFFFF` |
| **Texto principal** | Grafite | `#242126` |
| **Texto secundário** | Cinza quente | `#6F6870` |

> **Regra de Aplicação do Dourado:** O dourado não deve ser usado em grandes blocos ou fundos. Funciona exclusivamente como detalhe, linha ornamental, ícone, borda fina, número de destaque ou estado de hover, garantindo elegância atemporal sem excessos.

---

## 2.3 Tipografia Oficial

- **Títulos e Headings:** `Cormorant Garamond` (ou `Playfair Display` / `DM Serif Display`) — transmite patrimônio, tradição imobiliária e elegância editorial.
- **Textos, Interface e Dados:** `Montserrat` (ou `Manrope` / `Inter`) — garante legibilidade limpa em cards, filtros, navegação e informações técnicas.

---

# 3. LANDING PAGE

## Objetivo

A landing page deve vender o produto, não apenas apresentar funcionalidades.

### Estrutura sugerida

1. Navbar
2. Hero
3. Prova visual do produto
4. Benefícios
5. Problemas que o SaaS resolve
6. Recursos principais
7. Dashboard / mockup
8. Gestão de imóveis
9. Gestão de leads
10. Gestão de corretores
11. Agenda e tarefas
12. Automação / follow-up
13. Indicadores e relatórios
14. Depoimentos / prova social
15. Planos
16. FAQ
17. CTA final
18. Footer

### Hero

Mensagem central:

> **Sua imobiliária em um só lugar.**

Subheadline:

> Organize imóveis, leads, corretores e vendas em uma plataforma criada para transformar operação em resultado.

CTAs:

- **Começar agora**
- **Ver demonstração**

Elementos visuais:

- Dashboard em mockup.
- Cards flutuantes.
- Indicadores.
- Notificações.
- Gráficos.
- Leads entrando.
- Status de negociação.
- Animação de background.

---

# 4. UX / MOTION DESIGN

As animações devem reforçar a experiência, não distrair.

### Animações desejadas

- Fade-in por seção.
- Slide-up.
- Parallax sutil.
- Cards com hover.
- Glow vermelho discreto.
- Elementos flutuantes no hero.
- Contadores animados.
- Transições entre estados.
- Skeleton loading.
- Feedback visual de ações.
- Modal e drawer com transições.
- Página de dashboard com entrada progressiva.

### Regras

- Respeitar `prefers-reduced-motion`.
- Evitar animações contínuas pesadas.
- Não prejudicar Core Web Vitals.
- Não usar movimento apenas por estética.
- Priorizar 60 FPS.
- Usar transform/opacity sempre que possível.

---

# 5. REGRA IMPORTANTE PARA MOBILE

Não assumir que `100vh` representa corretamente a área visível em celulares.

Para seções full-screen, priorizar:

```css
min-height: 100dvh;
```

Quando necessário, usar fallback e/ou `svh`/`lvh` de acordo com o comportamento desejado.

Também considerar:

```css
padding-bottom: env(safe-area-inset-bottom);
```

### Regra do projeto

> Nunca criar uma seção mobile crítica usando apenas `height: 100vh` sem validar o comportamento da UI dinâmica do navegador.

---

# 6. ARQUITETURA RECOMENDADA

## Front-end

Stack recomendada:

- Next.js
- TypeScript
- React
- Tailwind CSS
- shadcn/ui
- Framer Motion
- React Hook Form
- Zod
- TanStack Query
- Lucide Icons

### Justificativa

Next.js fornece uma base adequada para:

- SEO
- Performance
- Landing pages
- Rotas
- Server Components quando aplicável
- SSR/SSG
- Integração com APIs
- Escalabilidade

TypeScript deve ser obrigatório no código de produção.

---

# 7. BACK-END

Arquitetura recomendada para a versão SaaS:

### Opção principal

- Node.js
- NestJS
- TypeScript
- PostgreSQL
- Prisma
- Redis
- Docker

### Responsabilidades

- Autenticação
- Autorização
- Multi-tenancy
- Usuários
- Imobiliárias
- Corretores
- Clientes
- Leads
- Imóveis
- Agenda
- Tarefas
- Pipeline
- Notificações
- Relatórios
- Auditoria
- Integrações

---

# 8. BANCO DE DADOS

Banco principal:

**PostgreSQL**

Entidades iniciais:

```text
organizations
users
roles
permissions
organization_members
brokers
customers
leads
lead_sources
properties
property_images
property_features
property_status_history
favorites
appointments
tasks
pipelines
pipeline_stages
deals
interactions
notifications
subscriptions
plans
payments
audit_logs
```

## Multi-tenancy

Cada registro pertencente a uma imobiliária deve estar relacionado ao seu:

```text
organization_id
```

Nenhuma consulta deve permitir acesso cruzado entre organizações.

---

# 9. AUTENTICAÇÃO E AUTORIZAÇÃO

Modelo:

```text
Organization
    └── Users
          ├── Owner
          ├── Admin
          ├── Manager
          ├── Broker
          └── Assistant
```

### Princípio

RBAC:

**Role-Based Access Control**

Permissões devem ser explícitas.

Exemplo:

```text
properties.read
properties.create
properties.update
properties.delete

leads.read
leads.create
leads.update
leads.assign

users.read
users.create
users.update
users.delete

reports.read
settings.update
billing.read
```

---

# 10. MÓDULOS DO SAAS

## 10.1 Dashboard

Indicadores:

- Leads novos
- Leads em atendimento
- Leads convertidos
- Negociações abertas
- Vendas
- Valor em negociação
- Imóveis ativos
- Corretores ativos
- Atendimentos pendentes
- Agenda do dia

## 10.2 Imóveis

CRUD completo:

- Cadastro
- Fotos
- Vídeos
- Endereço
- Características
- Preço
- Condomínio
- IPTU
- Tipo
- Finalidade
- Status
- Corretor responsável
- Código interno

Status:

```text
Rascunho
Ativo
Reservado
Negociação
Vendido
Alugado
Inativo
```

## 10.3 Leads

Origem:

- Site
- WhatsApp
- Instagram
- Facebook
- Portal imobiliário
- Indicação
- Cadastro manual

Pipeline:

```text
Novo
Contato iniciado
Qualificado
Visita agendada
Propçãosta
Negociação
Fechado
Perdido
```

## 10.4 Clientes

- Dados pessoais
- Contatos
- Preferências
- Histórico
- Imóveis de interesse
- Interações
- Agenda
- Negociações

## 10.5 Corretores

- Perfil
- CRECI
- Contatos
- Imóveis atribuídos
- Leads
- Conversões
- Metas
- Desempenho

## 10.6 Agenda

- Visitas
- Reuniões
- Follow-ups
- Tarefas
- Compromissos

## 10.7 Automação

Possibilidades futuras:

- Follow-up automático
- Lembretes
- Distribuição de leads
- Mudança automática de estágio
- Alertas
- Templates de mensagens
- Integração com WhatsApp

## 10.8 Relatórios

- Conversão por corretor
- Conversão por origem
- Funil
- Vendas
- Ticket médio
- Tempo médio até conversão
- Imóveis mais procurados
- Performance comercial

---

# 11. ESTRUTURA DE FRONT-END

Estrutura sugerida:

```text
src/
├── app/
│   ├── (marketing)/
│   │   ├── page.tsx
│   │   ├── pricing/
│   │   └── contato/
│   │
│   ├── (auth)/
│   │   ├── login/
│   │   ├── cadastro/
│   │   └── recuperar-senha/
│   │
│   └── dashboard/
│       ├── page.tsx
│       ├── imoveis/
│       ├── leads/
│       ├── clientes/
│       ├── corretores/
│       ├── agenda/
│       ├── relatorios/
│       └── configuracoes/
│
├── components/
│   ├── ui/
│   ├── layout/
│   ├── dashboard/
│   ├── properties/
│   ├── leads/
│   ├── customers/
│   └── shared/
│
├── features/
│   ├── auth/
│   ├── properties/
│   ├── leads/
│   ├── customers/
│   ├── brokers/
│   └── dashboard/
│
├── hooks/
├── lib/
├── services/
├── types/
├── schemas/
├── constants/
└── utils/
```

### Princípio

Separar:

- UI
- domínio
- serviços
- estado
- validação
- tipos
- infraestrutura

Evitar colocar regras de negócio dentro de componentes visuais.

---

# 12. DESIGN SYSTEM

Criar componentes reutilizáveis:

```text
Button
Input
Select
Textarea
Modal
Drawer
Dropdown
Tooltip
Tabs
Card
Badge
Avatar
Table
DataTable
Pagination
Calendar
DatePicker
Toast
Alert
Skeleton
EmptyState
ConfirmDialog
SearchInput
FilterBar
StatCard
ChartCard
```

### Componentes de negócio

```text
PropertyCard
PropertyStatus
LeadCard
LeadPipeline
LeadTimeline
BrokerCard
CustomerCard
AppointmentCard
DealCard
DashboardMetric
```

---

# 13. ACESSIBILIDADE

Obrigatório:

- Contraste WCAG.
- Navegação por teclado.
- Focus states.
- Labels corretos.
- `aria-*` quando necessário.
- Botões semânticos.
- Não depender somente de cor.
- Respeitar `prefers-reduced-motion`.
- Tamanho adequado de áreas clicáveis.

---

# 14. RESPONSIVIDADE

Breakpoints devem ser definidos com base no layout, não em dispositivos específicos.

Testar:

- Mobile pequeno
- Mobile grande
- Tablet
- Notebook
- Desktop
- Ultrawide

Prioridade:

**Mobile-first**

Validar especialmente:

- Navbar
- Sidebar
- Tabelas
- Cards
- Modais
- Formulários
- Dashboard
- Gráficos
- Upload de imagens

---

# 15. PERFORMANCE

Metas:

- Lighthouse alto.
- Core Web Vitals saudáveis.
- Imagens otimizadas.
- Lazy loading.
- Code splitting.
- Fontes otimizadas.
- Evitar JS desnecessário.
- Cache adequado.
- Paginação em listas grandes.
- Debounce em pesquisas.
- Virtualização quando necessário.

---

# 16. SEO

Landing page:

- Title
- Meta description
- Open Graph
- Twitter/X cards
- Sitemap
- Robots
- Canonical
- Structured Data
- Headings semânticos

SEO local para imobiliária:

- Cidade
- Região
- Tipos de imóveis
- Serviços
- Conteúdo útil
- Landing pages específicas

---

# 17. SEGURANÇA

Obrigatório:

- Hash seguro de senhas.
- JWT/session segura.
- Rate limiting.
- Validação server-side.
- Sanitização.
- Proteção contra SQL injection via ORM.
- Controle de permissões.
- Isolamento multi-tenant.
- Logs de auditoria.
- Secrets fora do código.
- HTTPS.
- CORS configurado.
- Proteção contra XSS/CSRF conforme arquitetura.

---

# 18. OBSERVABILIDADE

Planejar:

- Logs estruturados
- Error tracking
- Métricas
- Health checks
- Auditoria
- Monitoramento de APIs
- Monitoramento de jobs

---

# 19. DEVOPS

Base:

```text
Git
GitHub
Docker
CI/CD
Environment Variables
Staging
Production
```

Ambientes:

```text
local
development
staging
production
```

Pipeline:

```text
Pull Request
    ↓
Lint
    ↓
Typecheck
    ↓
Unit Tests
    ↓
Integration Tests
    ↓
Build
    ↓
Deploy
```

---

# 20. TESTES

Pirâmide:

```text
        E2E
      /-----\
   Integration
  /-----------\
      Unit
```

Testar principalmente:

- Autenticação
- Permissões
- Multi-tenancy
- CRUD de imóveis
- Pipeline de leads
- Agenda
- Relatórios
- Assinatura
- APIs críticas

---

# 21. INTEGRAÇÕES FUTURAS

Possíveis:

- WhatsApp
- E-mail
- Google Calendar
- Google Maps
- Portais imobiliários
- Instagram
- Facebook Lead Ads
- Stripe/Mercado Pago
- Storage de imagens
- IA para atendimento
- IA para descrição de imóveis
- IA para classificação de leads

---

# 22. IA NO PRODUTO

Futuro módulo de inteligência:

### Assistente comercial

Pode:

- Resumir histórico do cliente.
- Sugerir imóveis.
- Classificar leads.
- Sugerir próximo follow-up.
- Criar descrição de imóvel.
- Criar anúncios.
- Gerar mensagens.
- Identificar leads quentes.
- Responder perguntas sobre carteira de imóveis.

---

# 23. ESTRATÉGIA DE DESENVOLVIMENTO

## Fase 0 — Descoberta

Definir:

- Nome
- Marca
- Público
- Problema
- Propçãosta de valor
- Personas
- Modelo de negócio
- Escopção do MVP

## Fase 1 — Design

Criar:

- Design system
- Landing page
- Login
- Dashboard
- Imóveis
- Leads
- Clientes
- Corretores
- Agenda

## Fase 2 — Protótipo

Objetivo:

> Demonstrar a experiência completa sem necessariamente ter todo backend implementado.

Usar dados mockados.

## Fase 3 — Backend

Implementar:

- Banco
- Auth
- RBAC
- Multi-tenancy
- APIs
- Upload
- Auditoria

## Fase 4 — Integração

Conectar frontend + backend.

## Fase 5 — Qualidade

- Testes
- Segurança
- Performance
- Responsividade
- Acessibilidade

## Fase 6 — Deploy

- Staging
- Production
- Monitoramento

---

# 24. PROMPT MESTRE PARA AI WEBSITE BUILDER

Use este prompt como base para ferramentas de geração de interface.

```text
Você é um arquiteto de software SaaS, engenheiro full-stack sênior,
especialista em UI/UX, design systems, acessibilidade, SEO,
performance, segurança e conversão.

Estamos construindo um SaaS profissional para imobiliárias e corretoras.

NÃO trate este projeto como um simples site institucional.

O produto possui dois grandes ambientes:

1. Marketing / Landing Page
2. Aplicação SaaS autenticada

OBJETIVO

Criar uma plataforma premium, moderna, tecnológica e escalável para
gerenciar imóveis, leads, clientes, corretores, agenda, negociações,
indicadores e operação comercial.

DIREÇÃO VISUAL

- Fundo preto e tons de grafite.
- Vermelho como cor principal de destaque.
- Tipografia sans-serif moderna.
- Visual premium.
- Cards sofisticados.
- Bordas discretas.
- Glow vermelho moderado.
- Microinterações.
- Motion design elegante.
- Dashboard com sensação de produto real.
- Mockups realistas.
- Mobile-first.

NÃO use estética genérica de template.
A interface deve parecer um produto SaaS comercial real.

LANDING PAGE

Criar:

- Navbar
- Hero
- CTA
- Mockup do dashboard
- Benefícios
- Problemas solucionados
- Recursos
- Gestão de imóveis
- Gestão de leads
- Gestão de corretores
- Agenda
- Automação
- Indicadores
- Prova social
- Planos
- FAQ
- CTA final
- Footer

COPYWRITING

Focar em benefícios e resultados.

Evitar simplesmente listar funcionalidades.

Exemplo:

"Pare de perder leads por falta de acompanhamento."

"Tenha sua operação comercial em um único lugar."

"Saiba exatamente o que está acontecendo na sua imobiliária."

APLICAÇÃO

Criar estrutura preparada para:

- Dashboard
- Imóveis
- Leads
- Clientes
- Corretores
- Agenda
- Negociações
- Relatórios
- Configurações

ARQUITETURA

Preferir:

- Next.js
- TypeScript
- Tailwind CSS
- Componentes reutilizáveis
- Arquitetura modular
- Design system

Não duplicar componentes.

RESPONSIVIDADE

Mobile-first.

Para full-screen mobile, NÃO depender apenas de 100vh.
Priorizar 100dvh quando apropriado.

PERFORMANCE

- Lazy loading
- Imagens otimizadas
- Code splitting
- Evitar JS desnecessário
- Animações performáticas

ACESSIBILIDADE

Seguir boas práticas WCAG.

MOTION

Usar animações suaves com transform e opacity.
Respeitar prefers-reduced-motion.

IMPORTANTE

Antes de gerar qualquer código:

1. Entenda a arquitetura.
2. Liste as telas.
3. Liste os componentes reutilizáveis.
4. Defina o design system.
5. Defina os estados das interfaces.
6. Identifique dependências.
7. Só então implemente.

Não criar código desnecessário.
Não inventar funcionalidades fora do escopção sem registrar como sugestão.
```

---

# 25. PROMPT PARA REVISÃO CRÍTICA

```text
Atue como um Staff Engineer + Senior UI/UX Designer.

Faça uma auditoria completa do projeto atual.

Analise:

1. Arquitetura
2. UX
3. UI
4. Responsividade
5. Acessibilidade
6. Performance
7. SEO
8. Segurança
9. Organização do código
10. Reutilização de componentes
11. Estado
12. Tratamento de erros
13. Loading states
14. Empty states
15. Error states
16. Escalabilidade
17. Multi-tenancy
18. Conversão da landing page

Para cada problema encontrado:

- explique o problema;
- classifique severidade;
- explique impacto;
- propçãonha solução;
- não altere nada sem justificar.

Depois produza uma lista priorizada:

P0 = bloqueador
P1 = crítico
P2 = importante
P3 = melhoria
```

---

# 26. PROMPT PARA REVISÃO DE UI/UX

```text
Analise esta interface como um Principal Product Designer.

Avalie:

- Hierarquia visual
- Contraste
- Tipografia
- Espaçamento
- Grid
- Consistência
- Componentes
- Estados
- Feedback
- Navegação
- Responsividade
- Acessibilidade
- Conversão

Procure problemas que um usuário comum perceberia,
mas também problemas que somente um designer experiente identificaria.

Propçãonha melhorias concretas.

Não transforme o produto em um design excessivamente complexo.
Priorize clareza, velocidade e conversão.
```

---

# 27. PROMPT PARA CODE REVIEW

```text
Faça um code review como Senior/Staff Engineer.

Verifique:

- TypeScript
- Arquitetura
- SOLID quando aplicável
- Separação de responsabilidades
- Duplicação
- Complexidade
- Performance
- Segurança
- Tratamento de erros
- Tipagem
- Testabilidade
- Escalabilidade
- Manutenibilidade

Não faça refatorações cosméticas.

Priorize mudanças que reduzam risco técnico ou melhorem
performance, segurança e manutenção.
```

---

# 28. PROMPT PARA OUTRA IA ASSUMIR O PROJETO

```text
Você está assumindo um projeto SaaS imobiliário existente.

A fonte de verdade do projeto é o documento:
SAAS_IMOBILIARIA_MASTER_CONTEXT

Leia todo o contexto antes de modificar qualquer coisa.

REGRAS:

1. Não presumir decisões que não estejam documentadas.
2. Não remover funcionalidades existentes sem autorização.
3. Não alterar arquitetura sem explicar impacto.
4. Respeitar o design system.
5. Reutilizar componentes existentes.
6. Manter compatibilidade mobile.
7. Priorizar acessibilidade.
8. Priorizar performance.
9. Registrar novas decisões no documento.
10. Ao terminar uma tarefa, informar:
   - o que foi alterado;
   - arquivos alterados;
   - decisões tomadas;
   - problemas encontrados;
   - próximos passos.

Se houver conflito entre o código e o documento,
analise o código atual e sinalize a inconsistência antes de
fazer mudanças destrutivas.
```

---

# 29. CHECKLIST DE CADA NOVA FEATURE

Antes:

```text
[ ] Problema definido
[ ] Objetivo definido
[ ] Usuário afetado
[ ] Critérios de aceite
[ ] UX definida
[ ] Estados definidos
[ ] API necessária
[ ] Banco necessário
[ ] Permissões necessárias
[ ] Impacto mobile
```

Durante:

```text
[ ] Componentes reutilizados
[ ] Tipagem
[ ] Loading
[ ] Empty state
[ ] Error state
[ ] Feedback
[ ] Acessibilidade
[ ] Responsividade
```

Depois:

```text
[ ] Testes
[ ] Code review
[ ] Performance
[ ] Segurança
[ ] Documentação
[ ] Changelog
```

---

# 30. DEFINIÇÃO DE PRONTO

Uma funcionalidade só é considerada concluída quando:

- Funciona.
- Está responsiva.
- Tem loading state.
- Tem empty state.
- Tem error state.
- Tem validação.
- Tem feedback para o usuário.
- Respeita permissões.
- Não quebra outras telas.
- Está documentada.
- Foi revisada.

---

# 31. DECISÕES PENDENTES

Preencher durante o projeto:

```text
Nome do produto:
Domínio:
Identidade visual:
Logo:
Público principal:
Modelo de cobrança:
Preço:
Stack definitiva:
Cloud:
Banco:
Autenticação:
Storage:
E-mail:
WhatsApp: PENDENTE DE VALIDAÇÃO — número de WhatsApp ainda não confirmado pela cliente. **Centralizado em Configurações → Corretora Val** (o header e o footer já o leem de lá; default atual: 554733000000). A partir de agora basta atualizar o campo na tela de configurações — não é mais necessário alterar código. (ALTA PRIORIDADE)
Gateway de pagamento:
Analytics:
Error tracking:
```

---

# 32. CHANGELOG DO PROJETO

Formato:

```text
## YYYY-MM-DD — Nome da alteração

### Alterado
-

### Criado
-

### Removido
-

### Decisões
-

### Impactos
-

### Próximos passos
-
```

---

# 33. REGISTRO DE PROMPTS

Todo prompt importante deve ser registrado.

Formato:

```text
## Prompt — [nome]

Objetivo:
-

Ferramenta:
-

Prompt:
-

Resultado:
-

Alterações feitas após o resultado:
-

Observações:
-
```

---

# 34. REGISTRO DE PROBLEMAS

```text
## Issue #[n]

Problema:
-

Causa:
-

Impacto:
-

Solução:
-

Arquivos afetados:
-

Status:
-
```

---

# 35. ROADMAP INICIAL

### MVP

- [ ] Landing page
- [ ] Cadastro
- [ ] Login
- [ ] Dashboard
- [ ] CRUD de imóveis
- [ ] Leads
- [ ] Clientes
- [ ] Corretores
- [ ] Agenda
- [ ] Pipeline
- [ ] Permissões
- [ ] Multi-tenancy

### V2

- [ ] Relatórios avançados
- [ ] Automação
- [ ] WhatsApp
- [ ] E-mail
- [ ] Notificações
- [ ] Assinaturas
- [ ] Billing
- [ ] Auditoria avançada

### V3

- [ ] IA
- [ ] Lead scoring
- [ ] Recomendação de imóveis
- [ ] Automação inteligente
- [ ] Integrações com portais
- [ ] Aplicativo mobile

---

# 36. PRINCÍPIOS NÃO NEGOCIÁVEIS

1. **Mobile-first.**
2. **TypeScript no código de produção.**
3. **Componentes reutilizáveis.**
4. **Acessibilidade desde o início.**
5. **Performance como requisito, não como etapa final.**
6. **Segurança desde o desenho da arquitetura.**
7. **Multi-tenancy corretamente isolado.**
8. **Nenhuma regra de negócio crítica somente no frontend.**
9. **Documentar decisões importantes.**
10. **Não adicionar complexidade sem benefício claro.**
11. **A landing page deve vender benefícios, não apenas funcionalidades.**
12. **O produto deve parecer SaaS real, não template genérico.**

---

# 37. REFERÊNCIAS RECEBIDAS

As imagens fornecidas pelo usuário foram usadas como referência para:

- Trilha Front-end/Back-end.
- Tecnologias modernas de desenvolvimento web.
- Frameworks mais utilizados.
- Organização de estrutura de frontend.
- Boas práticas de viewport mobile (`100dvh`).
- Organização modular por componentes, hooks, services, pages, utils etc.

Observação: as referências são direcionais, não regras absolutas. A arquitetura final deve ser definida com base nos requisitos reais do SaaS.

---

# 38. PRÓXIMA ETAPA RECOMENDADA

Antes de gerar dezenas de telas, fechar primeiro:

1. Nome e posicionamento do SaaS.
2. Persona principal.
3. Propçãosta de valor.
4. Escopção do MVP.
5. Sitemap.
6. Fluxos principais.
7. Design system.
8. Arquitetura técnica.
9. Modelo de dados.
10. Wireframe.
11. Protótipo visual.
12. Implementação.
13. Backend.
14. Integrações.
15. QA.
16. Deploy.

**A prioridade é construir uma fundação correta antes de aumentar o volume de código.**

---

# 23. PROJETO CONCRETO — CORRETORA VAL

Esta seção registra o contexto específico do primeiro projeto real que utilizará esta arquitetura e deve ser tratada como fonte de verdade para decisões futuras relacionadas à Corretora Val.

## 23.1 Identidade do projeto

**Marca:** Corretora Val  
**Domínio:** `corretoraval.com.br`  
**Responsável / fundadora:** Valdete Gonçalves de Melo  
**CRECI:** SC 56372-F  
**Região de atuação:** Balneário Camboriú e Camboriú — SC

O domínio já está registrado e a maior parte da estratégia, identidade visual, conteúdo, fotos, estrutura do site, mapa de navegação e planejamento de SEO já está definida.

## 23.2 Objetivos do site

O site deve atender simultaneamente a:

- Venda de imóveis.
- Locação anual.
- Locação por temporada.
- Administração de imóveis.
- Captação de proprietários.
- Construção de autoridade e confiança.
- Publicação de conteúdo e Blog.
- Geração de leads.
- Apresentação institucional da marca.
- Preparação para futuras expansões digitais.

## 23.3 Escopção já definido pela cliente

A cliente informou que já possui:

- Domínio.
- Marca.
- Logo.
- Estrutura.
- Conteúdo.
- Projeto executivo.
- SEO planejado.
- Fotos.

Portanto, o trabalho de desenvolvimento deve priorizar a transformação desse material estratégico em uma experiência digital profissional, administrável e escalável.

## 23.4 Plataforma inicial

**WordPress** é a plataforma definida para a primeira implementação do site.

Requisitos:

- Site totalmente administrável pela cliente.
- Cadastro e edição de imóveis sem necessidade de programação.
- Gestão de conteúdo.
- Blog.
- SEO.
- Estrutura preparada para expansão.
- Interface profissional e responsiva.
- Boa performance.
- Segurança.
- Facilidade de manutenção.

A arquitetura do WordPress deve evitar dependência excessiva de plugins quando uma solução estruturada e sustentável puder ser implementada de outra forma.

## 23.5 Estrutura principal de navegação

```text
INÍCIO
QUEM SOMOS
VENDA
LOCAÇÃO ANUAL
TEMPORADA
ADMINISTRAÇÃO
HISTÓRIAS
BLOG
CONTATO
WHATSAPP
```

Também devem existir mecanismos claros de:

- Busca de imóveis.
- Filtros.
- Conversão para WhatsApp.
- Formulários de contato.
- Captação de proprietários.
- Solicitação de atendimento.

## 23.6 Quem Somos — versão oficial

### Headline

**Minha História. Meu Compromisso.**

### Subheadline

**Desde 1990, uma trajetória construída com trabalho, família e confiança.**

### Informação histórica crítica

> O ano correto do início da trajetória de Valdete Gonçalves de Melo no mercado imobiliário é **1990**. Qualquer material futuro que utilize 1990 está incorreto e deve ser corrigido.

A trajetória começou em **1990**, em Curitiba, quando Valdete recebeu um convite para trabalhar na tradicional Imobiliária Gonzaga. Iniciou como secretária, passou pela apresentação de imóveis, realização de vistorias e posteriormente pela intermediação entre proprietários e locatários.

Depois de outros caminhos profissionais, retornou ao mercado imobiliário em **2019**, já em Balneário Camboriú.

Dessa trajetória nasceu a Corretora Val.

## 23.7 Linha do tempo oficial

```text
1990
Início da trajetória no mercado imobiliário em Curitiba,
na Imobiliária Gonzaga.

2000
Novo ciclo profissional e experiências que ampliaram
a visão de trabalho, responsabilidade e cuidado com pessoas.

2019
Retorno ao mercado imobiliário em Balneário Camboriú.

HOJE
Corretora Val — administração de patrimônios,
locação anual, temporada e compra e venda.
```

> Datas e descrições intermediárias devem ser refinadas conforme o projeto executivo original, mas **1990** é a data oficial de início da trajetória imobiliária.

## 23.8 Posicionamento institucional

A Corretora Val deve ser percebida como:

- Humana.
- Confiável.
- Familiar.
- Experiente.
- Organizada.
- Transparente.
- Próxima do cliente.
- Especialista em patrimônio e locação.
- Moderna sem perder o caráter humano.

O posicionamento não deve transformar a marca em uma imobiliária genérica baseada apenas em anúncios de imóveis.

O diferencial central é:

> **Mais do que intermediar negócios, a Corretora Val administra patrimônios, constrói confiança e aproxima pessoas de novos capítulos de suas vidas.**

## 23.9 Serviços

### Venda

Intermediação de compra e venda de imóveis com atendimento personalizado.

### Locação Anual

Gestão e intermediação de imóveis para locação de longo prazo.

### Temporada

Operação voltada à locação de curta duração, com foco em experiência, organização e rentabilidade do imóvel.

### Administração

Serviço estratégico para proprietários que desejam delegar a gestão do patrimônio com segurança e acompanhamento.

### Captação de Proprietários

Área específica para transformar proprietários em potenciais clientes da administração, locação ou venda.

## 23.10 Futuras expansões

A arquitetura deve deixar espaço para:

### Meu Patrimônio

Área futura para proprietários acompanharem seus imóveis, contratos, informações financeiras, documentos e indicadores.

### ValIA

Futura camada de inteligência artificial da Corretora Val, potencialmente aplicada a:

- Atendimento.
- Busca de imóveis.
- Qualificação de leads.
- Conteúdo.
- Análise de opçãortunidades.
- Suporte ao proprietário.
- Automação operacional.

Essas funcionalidades não devem ser implementadas prematuramente no MVP, mas a arquitetura não deve bloquear sua futura inclusão.

## 23.11 Direção visual da Corretora Val

A referência visual apresentada pela cliente utiliza uma estética sofisticada, afetiva e institucional, diferente da identidade genérica de SaaS preto/vermelho definida para o produto SaaS.

Para a **Corretora Val**, priorizar:

- Roxo profundo / ameixa.
- Dourado.
- Branco / off-white.
- Fotografias reais.
- Elegância editorial.
- Tipografia sofisticada combinada com fonte sans-serif para textos funcionais.
- Elementos de família, confiança e patrimônio.
- Uso cuidadoso de linhas, molduras e detalhes dourados.
- Fotografia como elemento central da narrativa.

**Importante:** a identidade visual da Corretora Val deve prevalecer sobre a identidade visual genérica do SaaS quando estivermos implementando este site específico.

## 23.12 Páginas e conteúdo

As páginas institucionais devem preservar a narrativa já aprovada pela cliente, especialmente:

- História da Valdete.
- Missão.
- Visão.
- Valores.
- Família.
- Manifesto.
- Assinatura institucional.

### Missão

Administrar patrimônios com responsabilidade, transparência e organização, oferecendo segurança para proprietários e tranquilidade para inquilinos, sempre por meio de um atendimento humano e personalizado.

### Visão

Ser reconhecida como referência em administração de imóveis e locações em Balneário Camboriú e Camboriú, unindo experiência, inovação e relacionamento de confiança.

### Valores

- Honestidade acima de qualquer negociação.
- Respeito às pessoas e ao patrimônio de cada cliente.
- Transparência em todas as etapas.
- Organização e compromisso com a excelência.
- Atendimento humano e personalizado.
- Aprendizado contínuo e inovação.

### Manifesto

> Não acreditamos que imóveis sejam apenas paredes.
>
> Cada chave representa um novo começo.
>
> Cada contrato simboliza confiança.
>
> Cada cliente faz parte da nossa história.
>
> É por isso que trabalhamos todos os dias com responsabilidade, transparência e respeito.
>
> Porque mais do que administrar imóveis, administramos patrimônios, construímos confiança e aproximamos pessoas do lugar onde viverão novas histórias.

### Assinatura institucional

**Corretora Val**  
**Valdete Gonçalves de Melo**  
**CRECI/SC 56372-F**

**Confiança que abre portas.**

## 23.13 Regra de conteúdo

Não inventar:

- Datas.
- CRECI.
- Endereços.
- Dados de imóveis.
- Depoimentos.
- Números de clientes.
- Resultados.
- Informações familiares.
- Certificações.

Quando uma informação não estiver definida, marcar como **PENDENTE DE VALIDAÇÃO**.

---

# 24. DECISÕES REGISTRADAS

### 2026-08-18 — Aprimoramento do Painel Administrativo (wp-admin)

**Decisão:** Aprimorar o painel administrativo nativo do WordPress (opção A escolhida pelo usuário) em vez de construir um painel separado ou reescrever o SaaS. O wp-admin já é o painel de gestão e foi customizado via plugin `corretora-val-core` (v1.1.0).

**Alterado:**
- `inc/class-meta-fields.php`: meta box do imóvel reorganizada em seções (Identificação, Financeiro, Características, Localização, Mídia, Opções) e **completada com os 8 campos que existiam no schema mas não eram renderizados**: `numero`, `complemento`, `estado`, `cidade_texto`, `andar`, `total_andares`, `mapa_lat`, `mapa_lng`.
- Novo campo de **galeria de fotos** (`_cv_galeria`, armazena IDs de anexos separados por vírgula) com integração `wp.media` no editor. Primeira foto da galeria serve de capa quando não há imagem destacada. Script: `assets/js/gallery.js`.
- Novo `inc/class-settings.php`: página **Configurações → Corretora Val** com WhatsApp (número + exibição), e-mail de contato, Instagram, Facebook e a opção "Painel simplificado". Helpers globais: `cvc_get_setting()` e `cvc_whatsapp_url()`.
- `parts/header.php` e `parts/footer.php`: substituíram o WhatsApp hardcoded `554733000000` pelos valores centralizados nas configurações (com fallback para o placeholder atual).
- Novo `inc/class-dashboard.php`: dashboard widget **"Corretora Val — Resumo da Operação"** com total de imóveis, publicados, rascunhos, destaques e distribuição por status.
- `inc/class-admin.php`: colunas ordenáveis de preço/código agora funcionam de verdade via `pre_get_posts` (`meta_value_num`/`meta_value`); coluna "Destaque" usa dashicon em vez de emoji; estilos da galeria adicionados.
- `corretora-val-core.php`: versão bumpada para **1.1.0** e novos módulos carregados.

**Decisões:**
- WhatsApp é gerenciado em um único lugar (Configurações → Corretora Val). O placeholder `554733000000` permanece como default até a cliente confirmar o número real.
- "Painel simplificado" só oculta menus (Comentários, Ferramentas, Plugins) para usuários **não administradores**, para não bloquear a dona do site.
- Galeria usa ID de anexos (sem duplicar arquivos), exposta na REST API como string.

**Próximos passos sugeridos:**
- Templates front-end do imóvel: `single-imovel.php` (detalhe), `archive-imovel.php` (listagem) e templates de taxonomia com busca/filtros.
- Formulário de contato/captação de proprietários com endpoint de recebimento de leads.

### 2026-08-11 — Correção histórica

**Decisão:** corrigir o início da trajetória imobiliária da Valdete Gonçalves de Melo de **1989 para 1990**.

**Impacto:**

- Página Quem Somos.
- Hero institucional.
- Linha do tempo.
- Textos SEO.
- Blog e conteúdos relacionados.
- Prompts para geração de conteúdo.
- Documentação do projeto.
- Qualquer futura apresentação ou material institucional.

### 2026-08-11 — Pivot da Direção Visual & Identidade de Marca

**Decisão:** O site público da Corretora Val **não deve parecer um SaaS imobiliário genérico**. O SaaS representa a arquitetura e infraestrutura back-end do produto, enquanto a interface pública adota uma identidade de **Imobiliária Boutique de Alto Padrão**, patrimonial, humana e editorial.

**Detalhamento:**
- **Paleta:** Roxo Profundo (`#35104F`), Ameixa (`#4A1768`), Lavanda (`#765184`), Dourado (`#B58A3A`), Champagne (`#D8BD82`), Off-white (`#F8F5EF`), Creme (`#F1EBE1`) e Grafite (`#242126`).
- **Tipografia:** `Cormorant Garamond` (Headings/Títulos) + `Montserrat` (Textos/Interface).
- **Narrativa:** Foco em gestão patrimonial, administração de imóveis, autoridade da fundadora Valdete (desde 1990), legado familiar e Balneário Camboriú.

**Status:** Aprovado e alinhado ao Master Context.

---

# 25. REGRA PARA OUTRAS IAs

Ao receber este documento, uma nova IA deve:

1. Ler o documento inteiro antes de propçãor alterações estruturais.
2. Diferenciar a **arquitetura SaaS genérica** do **site público da Corretora Val** (que é uma Imobiliária Boutique).
3. Não substituir decisões já aprovadas sem justificar a mudança.
4. Considerar `1990` como o ano oficial da trajetória imobiliária da Valdete.
5. Preservar a identidade e o posicionamento boutique da Corretora Val.
6. Registrar novas decisões neste documento.
7. Marcar informações desconhecidas como **PENDENTE DE VALIDAÇÃO**.
8. Não inventar conteúdo institucional.
9. Priorizar arquitetura escalável.
10. Evitar retrabalho: antes de criar uma nova solução, verificar se ela já foi definida neste documento.

---

# 26. HISTÓRICO DE IMPLEMENTAÇÃO E STATUS DO CÓDIGO (LOCAL WORDPRESS)

### 2026-08-11 — Fase 1 & Fase 2: Ambiente Local e Arquitetura WordPress (Concluído)

**Status:** Ambiente local configurado no Windows via **Local**, tema customizado e plugin core criados e versionados com Git.

#### 1. Estrutura do Tema (`wp-content/themes/corretora-val/`)
- `style.css`: Cabeçalho oficial do tema.
- `theme.json`: Design tokens (preparado para atualização dos tokens Roxo/Dourado/Off-white e fontes Cormorant Garamond + Montserrat).
- `functions.php`: Modularizado, importando `inc/setup.php`, `inc/enqueue.php` e `inc/helpers.php`.
- `inc/setup.php`: Suporte a HTML5, thumbnails, title-tag, custom logo, editor styles e menus de navegação (`primary`, `footer`, `mobile`).
- `inc/enqueue.php`: Enqueue de Google Fonts (`Cormorant Garamond` + `Montserrat`), `main.css`, `main.js` (com `wp_localize_script`) e remoção de emojis nativos para performance.
- `inc/helpers.php`: Helpers de carregamento de partials (`cv_get_part`), formatação de preço (`cv_format_price`), renderização de logo e classes CSS.
- `parts/header.php`: Navigation bar semântica com logo, menu principal, botões CTA e mobile burger menu acessível.
- `parts/footer.php`: Rodapé institucional com 4 colunas (marca+social, imóveis, empresa, contato) e copyright.
- `templates/home.php`: Template customizado da Página Inicial com Hero Section, CTAs e Grid de Imóveis em Destaque.
- `front-page.php`: Página Inicial oficial que substitui o fallback do WordPress com Hero (badge desde 1990), Seção de Serviços (Venda, Locação Anual, Temporada, Administração), Seleção de Imóveis em Destaque, Institucional Valdete, Manifesto com CRECI/SC 56372-F e CTA Final.
- `assets/css/main.css`: Design System Vanilla CSS estendido para dar suporte total à `front-page.php` (cards de serviços, manifesto, badges de tradição e responsividade).
- `assets/js/main.js`: Lógica do header responsivo com scroll, burger menu acessível (`aria-expanded` + tecla Escape), smooth scroll e Intersection Observer.

#### 2. Estrutura do Plugin Core (`wp-content/plugins/corretora-val-core/`)
- `corretora-val-core.php`: Ponto de entrada com constante de versão e carregamento modular dos componentes.
- `inc/class-post-types.php`: Registro do Custom Post Type `imovel` (`/imovel/`, suporte a REST API, ícone `dashicons-building`).
- `inc/class-taxonomies.php`: Registro de 5 taxonomias para o CPT Imóvel:
  - `cv_operacao` (Venda, Locação, Temporada, Lançamento)
  - `cv_tipo` (Apartamento, Casa, Cobertura, Terreno, etc.)
  - `cv_cidade`
  - `cv_bairro`
  - `cv_status` (Rascunho, Ativo, Reservado, Negociação, Vendido, Alugado, Inativo)
- `inc/class-meta-fields.php`: Meta box e sanitização de 24 meta fields para o imóvel (código, preços de venda/condomínio/IPTU, áreas, quartos, suítes, vagas, permuta, destaque na home, tour virtual, vídeo) expostos na REST API.
- `inc/class-admin.php`: Customização da listagem de imóveis no painel admin do WordPress (colunas customizadas ordenáveis para preço, código, destaque e taxonomias).

#### 3. Repositório Git
- `.gitignore` configurado excluindo arquivos do WordPress core, uploads e arquivos locais temporários.
- Commits realizados:
  - `feat: estrutura base do tema corretora-val e plugin corretora-val-core`
  - `feat: adiciona template home.php com hero e destaques`
  - `docs: atualiza SAAS_MASTER_CONTEXT.md com histórico de implementação das Fases 1 e 2`
  - `feat: implementa a nova identidade Boutique (Roxo/Ameixa, Dourado, Off-white, Cormorant Garamond) no Tema Corretora Val`
  - `feat: adiciona front-page.php oficial e adiciona os estilos correspondentes no main.css`
  - `fix: corrige estruturação nativa do WordPress (header.php/footer.php) e adiciona suporte min-height 100dvh na Hero`

### 2026-08-11 — Correção do Carregamento da Home (`front-page.php`) & Auditoria Visual

**Causa Raiz do "Hello World":** O tema utilizava `cv_get_part( 'header' )` sem possuir os arquivos nativos `header.php` e `footer.php` na raiz da pasta do tema. Quando a função nativa `get_header()` do WordPress era executada pelo `front-page.php`, o WordPress não encontrava `header.php` no tema ativo e fallbacks de chamadas internas acionavam mecanismos que resultavam no render do template padrão de posts (`index.php`).

**Correção Aplicada:**
1. Criados os arquivos nativos `header.php` e `footer.php` na raiz do tema `wp-content/themes/corretora-val/`, que invocam `cv_get_part('header')` e `cv_get_part('footer')`.
2. Removidas as chamadas duplicadas diretas `cv_get_part()` de `front-page.php`, `index.php` e `templates/home.php`, delegando exclusivamente às funções padrãonizadas `get_header()` e `get_footer()`.
3. Ajustado o estilo da seção `.cv-hero` em `main.css` para utilizar `min-height: 100dvh` (em conformidade com a regra de viewport mobile do Master Context).





### 2026-08-11 � Cria��o de page.php e P�ginas Institucionais

**Causa Raiz Confirmada:** Assim como o bug "Hello World" da home, as 8 p�ginas institucionais (Quem Somos, Venda, Loca��o Anual, Temporada, Administra��o, Hist�rias, Blog, Contato) n�o possu�am template espec�fico no tema. O WordPress ca�a para o fallback index.php (loop de posts), exibindo "Nenhum conte�do encontrado" no lugar do layout institucional correto.

**Corre��o Aplicada:**
1. Criado wp-content/themes/corretora-val/page.php � template padr�o para todas as p�ginas institucionais.
2. Estrutura do template: get_header() ? Hero com Featured Image (opcional) ? Page Header com H1 e Breadcrumb (In�cio � [P�gina]) ? <main> com �rea de leitura max-width 740px (cv-page-content) suportando 	he_content() / Gutenberg nativamente ? estado vazio marcado como <!-- PENDENTE DE VALIDA��O --> ? get_footer().
3. Adicionados estilos em main.css (se��o "P�ginas Institucionais � v1.0.0"): .cv-page-hero, .cv-page-header, .cv-breadcrumb, .cv-page-content com tipografia de leitura confort�vel, suporte a blocos Gutenberg e responsividade mobile.
4. Commit: eat: cria page.php institucional com breadcrumb, hero opcional e area de leitura boutique

**Regra de Governan�a:** N�o foi inserido conte�do institucional no template. As 8 p�ginas exibem estado vazio <!-- PENDENTE DE VALIDA��O --> at� preenchimento via editor WordPress.

### 2026-08-11 � Corre��o de Duplica��o no Header e Responsividade em Telas Intermedi�rias

**Problema 1 � Duplica��o de "Administra��o"**
- Causa raiz confirmada: o item "Administra��o" existia simultaneamente no wp_nav_menu() (location 'primary') E como bot�o CTA hardcoded em .cv-header__actions (linha 43 de parts/header.php).
- **Decis�o UX (definitiva):** "Administra��o" � um CTA de neg�cio para capta��o de propriet�rios, funcionalmente diferente de um item de navega��o comum. Mantido como bot�o pill/ghost em .cv-header__actions. Removido do Menu Principal via scratch/remove_admin_menu_item.php (deletou o nav_menu_item ID: 22).
- O menu principal exibe agora 7 itens: IN�CIO, QUEM SOMOS, VENDA, LOCA��O ANUAL, TEMPORADA, HIST�RIAS, BLOG, CONTATO.

**Problema 2 � Wrap em telas intermedi�rias (1025px�1280px)**
- Causa raiz: com 7 itens de menu + logo + 2 bot�es CTA, o header n�o cabia em uma linha com gap: 2rem nos itens antes do colapso em 1024px.
- Corre��es aplicadas em main.css:
  - white-space: nowrap em .cv-nav__list li a (elimina quebra de texto em cada link).
  - lex-shrink: 0 em cada li do menu (itens n�o comprimem � v�o para burger antes disso).
  - lex-shrink: 0 em .cv-header__actions (bloco CTA sempre vis�vel quando n�o colapsa).
  - Media query intermedi�ria (min-width: 1025px) and (max-width: 1280px): reduz gap para --cv-space-3, font-size dos links para  .6875rem (11px), compacta bot�es CTA.
  - Burger menu antecipado de 1024px para 1280px � elimina o estado quebrado intermedi�rio.
  - Nota: o breakpoint 1024px do footer grid permanece inalterado (� independente do header).

### 2026-08-11 � Revis�o do Breakpoint do Header e Acessibilidade de Fonte

**Revis�o solicitada:** O font-size de 11px (0.6875rem) aplicado na faixa intermedi�ria estava abaixo do m�nimo recomendado por WCAG (12px) e boas pr�ticas de navega��o.

**An�lise de espa�o (c�lculo real por largura):**
| Largura | Dispon�vel | Menu 8 itens @13px + gap 12px | Logo | Actions | Total | Margem |
|---|---|---|---|---|---|---|
| 1024px | 976px | 540px (LOCA��O ANUAL) | 140px | 272px | ~968px | 8px (apertado) |
| 1121px | 1073px | 497px (LOCA��O abreviado) | 140px | 272px | ~941px | 132px ? |
| 1366px | 1318px | 540px (LOCA��O ANUAL completo) | 140px | 272px | ~968px | 350px ? |

**Decis�es aplicadas:**
1. **Font-size mantido em 13px (0.8125rem) em todas as telas** � sem redu��o abaixo de 12px. WCAG respeitado.
2. **Abrevia��o "Loca��o Anual" ? "Loca��o" no range 1121�1365px** via filtro 
av_menu_item_title em inc/helpers.php. Implementa��o: dois <span> sobrepostos (.cv-nav__label-full / .cv-nav__label-short); o span curto tem ria-hidden="true" para n�o duplicar leitura de tela. Mobile drawer sempre exibe o texto completo (!important no CSS).
3. **Burger breakpoint: 1120px** (era 1280px � desnecessariamente alto). Justificativa: abaixo de 1121px o menu de 8 itens n�o cabe sem comprimir fonte abaixo do m�nimo WCAG, mesmo com gap m�nimo.
4. **Overflow:hidden removido** do .cv-header__inner (poderia cortar shadow/dropdown).
5. Bot�es CTA no range 1121�1365px: padding reduzido, mas font-size m�nimo de 12px (0.75rem).

**Arquivos alterados:**
- inc/helpers.php � filtro cv_nav_abbreviate_item_title adicionado.
- ssets/css/main.css � breakpoints reestruturados; spans de abrevia��o controlados por CSS.

### 2026-08-11 � Remo��o do Breadcrumb em P�ginas Institucionais (Revers�o)

**Contexto:** O breadcrumb ("In�cio � Nome da P�gina") havia sido adicionado anteriormente em page.php. Como o site possui estrutura de navega��o plana (todas as p�ginas s�o de 1� n�vel, sem subp�ginas), a exibi��o do breadcrumb era redundante em rela��o ao menu principal, que j� sinaliza visualmente a p�gina ativa via .current-menu-item.

**A��es realizadas:**
1. **page.php**: Removido o bloco <nav class="cv-breadcrumb">. O H1 renderiza limpo dentro do cv-page-header.
2. **ssets/css/main.css**: Zerado margin-top do .cv-page-header__title para eliminar o v�o que existia abaixo do breadcrumb.
3. **Decis�o de CSS**: As regras .cv-breadcrumb foram mantidas no CSS por�m **comentadas**, reservando o componente para reativa��o futura no caso de inclus�o de p�ginas hier�rquicas (ex: Blog > Categoria > Post).

### 2026-08-11 � Conte�do Institucional da P�gina "Administra��o" (ID 13, /administracao)

**Status:** Publicada com Conte�do Institucional Base (Aguardando detalhamento operacional da cliente).

**Conte�do Inserido (Blocos Gutenberg Nativos):**
- **Heading H2**: "Administra��o de Im�veis com quem entende de patrim�nio" + Subheadline "Seguran�a para propriet�rios, tranquilidade para inquilinos."
- **Introdu��o**: Par�grafo sobre gest�o respons�vel, transparente e humana de patrim�nio.
- **H3**: "Por que administrar seu im�vel com a Corretora Val" + Lista com 4 marcadores (Transpar�ncia, Organiza��o, Atendimento humano, Experi�ncia de mercado desde 1990).
- **H3**: "O que a administra��o inclui" � Se��o mantida vazia com coment�rio HTML <!-- PENDENTE DE VALIDA��O: ... --> no c�digo-fonte para detalhamento de servi�os, taxas e prazos.
- **H3**: "Como funciona" � Se��o mantida vazia com coment�rio HTML <!-- PENDENTE DE VALIDA��O: ... --> no c�digo-fonte para detalhamento do fluxo operacional.
- **H3**: "Quer saber mais?" + CTAs "Falar no WhatsApp" (cv-btn cv-btn--gold) e "Enviar mensagem" (cv-btn cv-btn--ghost).

**Governan�a:** A p�gina est� com a estrutura institucional completa no ar, sem conte�dos inventados ou placeholders vis�veis, aguardando defini��es operacionais da Sra. Valdete.

### 2026-08-11 � Corre��o de Defeitos e Padroniza��o Gutenberg da P�gina "Administra��o" (ID 13)

**Diagn�stico e Solu��o de Problemas:**
1. **Duplica��o de Conte�do:** Resolvida. A duplica��o ocorreu durante a execu��o da atualiza��o anterior onde o conte�do foi concatenado. O post_content foi resetado e substitu�do por uma �nica ocorr�ncia de cada bloco.
2. **Link de WhatsApp:** PENDENTE DE VALIDAÇÃO: número de WhatsApp ainda não confirmado pela cliente. Placeholder atual: 554733000000 (idêntico ao utilizado no header e footer). Substituir em TODOS os locais assim que a Valdete fornecer o número real.
3. **URL Relativa:** Substitu�da a URL absoluta hardcoded pelo caminho relativo /contato/ no bot�o "Enviar mensagem".
4. **Sintaxe Gutenberg dos Coment�rios Pendentes:** Os coment�rios HTML foram encapsulados no wrapper correto (<!-- wp:paragraph --><p><!-- PENDENTE DE VALIDA��O: ... --></p><!-- /wp:paragraph -->), eliminando qualquer risco de erro de bloco inv�lido no WP-Admin.
5. **Estilo dos Bot�es (Op��o A Aplicada):** Aplicada a Op��o A adicionando className: "cv-btn cv-btn--gold" e cv-btn cv-btn--ghost aos blocos nativos wp:button. Adicionado suporte expl�cito no ssets/css/main.css garantindo que os bot�es Gutenberg herdem a identidade visual Boutique (Ouro e Roxo Ghost) com hover e tipografia id�nticos ao Hero do site.
6. **Espa�amento de Se��es Pendentes:** Adicionadas regras de respiro em main.css (.cv-page-content p:empty e .cv-page-content h3 + h3), garantindo dist�ncia vertical harmoniosa de ~76px entre os headings H3 consecutivos mesmo sem conte�do vis�vel.

### 2026-08-11 � Corre��o de Hover em Bot�es Gutenberg e Documenta��o do WhatsApp

**1. Hover em Bot�es Gutenberg (.cv-btn--ghost / .cv-btn--gold / .cv-btn--primary):**
- **Causa Raiz Exata:** As regras adicionadas anteriormente utilizavam !important apenas em algumas propriedades e n�o em outras, e utilizavam 	ransition: all gen�rico. Durante o hover, o navegador transicionava o ackground-color e o color em instantes sutilmente desalinhados, mantendo temporariamente o texto com a mesma cor do fundo (roxo sobre roxo no .cv-btn--ghost).
- **Corre��o:** Removida a depend�ncia de !important. Aumentada a especificidade composta de forma natural (ex: .cv-page-content .wp-block-button .wp-block-button__link.cv-btn--ghost), superando as regras nativas do Gutenberg (0,3,2) vs (0,1,1).
- **Transi��o Sincronizada:** Declarada transi��o expl�cita 	ransition: background-color var(--cv-transition), color var(--cv-transition), border-color var(--cv-transition), transform var(--cv-transition), box-shadow var(--cv-transition); com o mesmo timing  .2s ease para todas as propriedades de cor, garantindo que o texto nunca fique invis�vel em nenhum frame de transi��o.

**2. Governan�a do N�mero de WhatsApp:**
- Atualizado o registro no SAAS_MASTER_CONTEXT.md (Se��o 31 - Decis�es Pendentes e Changelog) explicitando que 554733000000 � um **placeholder tempor�rio n�o validado** e n�o o n�mero oficial.
- Marcado como item de Alta Prioridade para substitui��o global assim que a cliente fornecer o n�mero real.

### 2026-08-11 � Conte�do Institucional da P�gina "Temporada" (ID 12, /temporada)

**Status:** Publicada com Conte�do Institucional Base (Aguardando detalhamento operacional de processo, valores e condi��es da cliente).

**Conte�do Inserido (Blocos Gutenberg Nativos):**
- **Heading H2**: "Temporada com organiza��o, experi�ncia e rentabilidade" + Subheadline "Seu im�vel bem cuidado, e seus h�spedes bem recebidos."
- **Introdu��o**: Par�grafo institucional sobre organiza��o, agilidade e cuidado nos detalhes da opera��o de temporada.
- **H3**: "Por que locar por temporada com a Corretora Val" + Lista de 5 marcadores (Foco em rentabilidade, Experi�ncia para o h�spede, Organiza��o, Atendimento humano, Experi�ncia de mercado desde 1990).
- **H3**: "Como funciona a temporada com a Corretora Val" � Mantida com o wrapper de par�grafo v�lido e o coment�rio HTML <!-- PENDENTE DE VALIDA��O: ... --> no c�digo-fonte.
- **H3**: "Valores e condi��es" � Mantida com o wrapper de par�grafo v�lido e o coment�rio HTML <!-- PENDENTE DE VALIDA��O: ... --> no c�digo-fonte.
- **H3**: "Quer saber mais?" + CTAs "Falar no WhatsApp" (cv-btn cv-btn--gold) e "Enviar mensagem" (cv-btn cv-btn--ghost com link relativo /contato/).

**Auditoria de Qualidade:**
- **Zero duplica��o**: Contagem estrita de H2 = 1 e H3 = 4 no banco de dados e no HTML renderizado.
- **Sintaxe Gutenberg 100% V�lida**: Blocos sem avisos de invalida��o no WP-Admin.

### 2026-08-11 � Regra de Governan�a DevOps: Remo��o e Ignora��o da Pasta scratch/ no Git

**Conven��o DevOps Definida:**
- A pasta scratch/ na raiz do projeto � destinada exclusivamente a scripts PHP utilit�rios pontuais ou de uso �nico que simulam comandos WP-CLI no ambiente local de desenvolvimento.
- **Regra:** A pasta scratch/ **nunca deve ser versionada no Git**. Adicionada a regra scratch/ no .gitignore.
- Todos os arquivos anteriormente versionados em scratch/ foram removidos do �ndice do Git (git rm --cached).
- Scripts descart�veis de uso �nico aplicados no banco foram removidos do disco. Permaneceram apenas utilit�rios reutiliz�veis de diagn�stico local (check_all_pages.php e check_menus.php), que continuam ignorados pelo Git.
