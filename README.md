# 🏢 Corretora Imobiliária - WordPress SaaS Platform

Plataforma SaaS profissional para imobiliárias e corretoras de imóveis, focada em centralizar operações comerciais, gestão de imóveis, captação de leads, atendimento e indicadores de performance.

---

## 🚀 Visão Geral do Projeto

O projeto foi arquitetado com foco em alta performance, desacoplamento e experiência visual moderna (UI/UX premium), combinando a flexibilidade do ecossistema WordPress com boas práticas de engenharia de software e governança modular.

### 🎯 Proposta de Valor
- **Central Comercial Inteligente:** Gestão centralizada de imóveis, clientes e leads.
- **Design Moderno e Responsivo:** UI premium com suporte nativo a blocos Gutenberg e tipografia moderna.
- **Arquitetura Modular:** Separação estrita entre tema visual (`corretora-val`) e regras de negócio/CPTs (`corretora-val-core`).
- **SEO & Otimização Técnica:** Estrutura semântica, meta tags configuradas e carregamento otimizado.

---

## 🛠️ Stack Tecnológica

- **Core Engine:** WordPress 6.x + PHP 8.x
- **Frontend / Styling:** Vanilla CSS moderno, Gutenberg Block Editor, Google Fonts (Inter, Outfit)
- **Tema Customizado:** `wp-content/themes/corretora-val`
- **Plugin de Negócios (Core):** `wp-content/plugins/corretora-val-core`
- **Ambiente Local:** LocalWP / Docker / WP-CLI
- **Versionamento & Governança:** Git (GitFlow simplificado), `.gitignore` limpo e padronizado

---

## 📁 Estrutura do Repositório

```text
wp-corretora/
├── wp-content/
│   ├── plugins/
│   │   └── corretora-val-core/      # Regras de negócio, CPTs, taxonomias e APIs
│   │       ├── includes/
│   │       └── corretora-val-core.php
│   └── themes/
│       └── corretora-val/           # Tema ativo, templates de página, CSS e assets
│           ├── assets/
│           ├── templates/
│           ├── functions.php
│           └── style.css
├── SAAS_MASTER_CONTEXT.md           # Blueprint mestre, regras de arquitetura e decisões
├── .gitignore                       # Filtros para ignorar core do WP e arquivos locais
└── README.md                        # Documentação principal do projeto
```

---

## 💻 Como Rodar o Projeto Localmente

### 1. Pré-requisitos
- [Local by Flywheel](https://localwp.com/) (ou ambiente PHP 8.1+ com MySQL/MariaDB e Nginx/Apache)
- [Git](https://git-scm.com/)

### 2. Instalação
1. Clone este repositório para o diretório `app/public` do seu site WordPress:
   ```bash
   git clone https://github.com/matheusferza/wp-corretora.git .
   ```
2. No painel administrativo do WordPress (`/wp-admin`):
   - Ative o tema **Corretora Val** em **Aparência > Temas**.
   - Ative o plugin **Corretora Val Core** em **Plugins**.
3. Configure os Menus e Páginas Institucionais conforme detalhado no [`SAAS_MASTER_CONTEXT.md`](SAAS_MASTER_CONTEXT.md).

---

## 📖 Documentação Adicional

Para entender a arquitetura completa, modelo de dados, fluxos de negócio e decisões de engenharia, consulte o arquivo [`SAAS_MASTER_CONTEXT.md`](SAAS_MASTER_CONTEXT.md).

---

## 👤 Autor

Desenvolvido por **[Matheus Souza Benini](https://github.com/matheusferza)**.