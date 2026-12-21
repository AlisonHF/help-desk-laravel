# 🎫 Help Desk

Sistema de chamados de suporte técnico: abertura, conversa entre usuário e técnico, resolução, notificações e permissões por papel.

![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![daisyUI](https://img.shields.io/badge/daisyUI-5-1AD1A5)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?logo=mysql&logoColor=white)
![Status](https://img.shields.io/badge/status-concluído-2ea44f)

## Sobre

Aplicação de abertura e gestão de chamados construída para aprender **Laravel na prática**. Trabalho profissionalmente com CodeIgniter 3, e este projeto foi onde explorei o jeito Laravel de resolver os mesmos problemas do dia a dia: autenticação, autorização, ORM, eventos, filas, e-mail e tarefas agendadas.

O escopo foi enxuto de propósito: a ideia era fazer cada parte do jeito idiomático do framework, não empilhar features. O projeto está **concluído** nesse escopo.

## Fluxo de um chamado

```
Aberto ──► Aguardando usuário ◄──► Em andamento ──► Resolvido ──► Finalizado
  │        (técnico respondeu)    (usuário respondeu)  (técnico)    (automático, após 2 dias)
  └─ primeira resposta de um técnico vincula o chamado a ele
```

1. O usuário abre o chamado com título, descrição e categoria. Todos os técnicos e admins são notificados.
2. O primeiro técnico que responde fica **vinculado** ao chamado.
3. A cada resposta o status alterna: resposta do técnico → *Aguardando usuário*; resposta do usuário → *Em andamento*. A outra parte é notificada.
4. O técnico resolve o chamado com uma mensagem de resolução. O status vai para *Resolvido*, `completed_in` é preenchido e o usuário é notificado.
5. Um comando agendado roda de hora em hora e move para *Finalizado* os chamados resolvidos há mais de 2 dias.

## Destaques técnicos

- Autenticação com **Laravel Fortify** (registro, login, logout e redefinição de senha por e-mail) com telas próprias em Blade
- Autorização com **Policies** (`TicketPolicy`) ligadas ao model pelo atributo `#[UsePolicy]`, com `before()` liberando o admin. As regras valem na rota (middleware `can:`), no controller (`Gate::authorize`) e nas views (`@can`)
- **Enums nativos do PHP** (`TicketStatus`, `TicketStatusGroup`, `UserPositions`) com `label()` e cor de badge centralizados no enum. A view nunca decide texto ou cor de status
- `TicketStatusGroup` agrupa status em *Ativos* e *Encerrados* para o filtro de situação da listagem
- Atributos do Laravel 13 (`#[Fillable]`, `#[Hidden]`, `#[Scope]`, `#[Signature]`) no lugar de propriedades e prefixos mágicos
- Regras de negócio no model: `Ticket::changeStatus()` e `Ticket::assignTechnician()`
- **Eventos e listeners** (`TicketCreated`, `TicketAnswered`, `TicketResolved`) desacoplam a ação do controller do envio de notificações
- **Notificações em fila** (`ShouldQueue`, com `tries` e `backoff`) pelos canais `database` e `mail`, com sino de notificações na navbar e tela de listagem com filtros
- **Comando Artisan agendado** (`tickets:finalize-resolved`) executado pelo scheduler
- **Transações** (`DB::beginTransaction` / `commit` / `rollBack`) em toda mutação de chamado e resposta
- **Log de auditoria** em toda mutação (quem criou, atualizou, respondeu ou excluiu) e `LogHelper::logError()` para padronizar o log de exceções
- Listagem com **filtros persistentes** na URL (protocolo, título, categoria, status, situação e período) e paginação com `withQueryString()`
- Layout responsivo com drawer (daisyUI) e componentes Blade reutilizáveis (cards, modal, toast, breadcrumb, sino de notificações)
- Ambiente completo em **Docker Compose**: app, fila, scheduler, MySQL e Mailpit

## Funcionalidades

| Módulo | Recursos |
|---|---|
| Auth | Registro, login, logout e "esqueci minha senha" via Fortify. Novo usuário já nasce com papel "usuário" |
| Chamados | Abertura com categoria, listagem por papel com filtros e paginação, visualização, edição, exclusão e resolução |
| Conversa | Respostas entre usuário e técnico dentro do chamado, com troca automática de status |
| Notificações | Sino com contador, marcar uma ou todas como lidas, abrir o chamado direto da notificação, listagem com filtros e envio por e-mail |
| Automação | Finalização automática de chamados resolvidos há mais de 2 dias |
| UI | Home com atalhos, breadcrumbs, toasts de sucesso/erro, tabela no desktop e cards no mobile |

## Papéis e permissões

| Papel | Visualiza | Edita | Responde | Resolve | Exclui |
|---|---|---|---|---|---|
| **Admin** | Todos | Todos | Ativos: próprios, vinculados a ele ou sem técnico | Chamados ativos | Todos |
| **Técnico** | Próprios, vinculados a ele e sem técnico | Os mesmos que visualiza | Ativos: próprios, vinculados a ele ou sem técnico | Chamados ativos | Próprios, enquanto abertos |
| **Usuário** | Somente os próprios | Os próprios | Os próprios, enquanto ativos | — | Os próprios, enquanto abertos |

*Ativo* = Aberto, Em andamento ou Aguardando usuário.

## Stack

**Backend:** Laravel 13 (PHP 8.3+), Fortify, filas e scheduler do Laravel
**Frontend:** Blade, Tailwind CSS 4, daisyUI 5, Alpine.js, Heroicons
**Build e qualidade:** Vite 8, Pest, Pint
**Infra:** Docker Compose com MySQL 8.4 e Mailpit (captura dos e-mails em ambiente local)

## Rodando o projeto

Pré-requisitos: Docker e Node 20+ (para os assets).

```bash
git clone https://github.com/AlisonHF/help-desk-laravel.git help-desk
cd help-desk

# Já vem configurado para o MySQL e o Mailpit do docker-compose.yml
cp .env.example .env

# Imagem PHP e dependências
docker compose build
docker compose run --rm app composer install
docker compose run --rm app php artisan key:generate

# Sobe app, fila, scheduler, MySQL e Mailpit
docker compose up -d

# Cria as tabelas, as categorias e dados de exemplo
docker compose exec app php artisan migrate --seed

# Assets (no host)
npm install
npm run dev
```

| Serviço | Endereço |
|---|---|
| Aplicação | http://localhost:8000 |
| Mailpit (e-mails enviados) | http://localhost:8025 |
| MySQL (no host) | `127.0.0.1:3307` |

O seed cria um admin para testes: **usertest@gmail.com** / **password**. Os demais usuários se cadastram pela tela de registro com o papel "usuário".

> Sem Docker para o PHP: suba só `docker compose up -d mysql mailpit`, troque no `.env` para `DB_HOST=127.0.0.1`, `DB_PORT=3307` e `MAIL_HOST=127.0.0.1`, rode `composer run setup` e depois `composer run dev` (servidor, fila e Vite juntos). Nesse caso o scheduler precisa de `php artisan schedule:work` num terminal à parte.

### Comandos úteis

```bash
# Finaliza na hora os chamados resolvidos há mais de N dias (padrão: 2)
docker compose exec app php artisan tickets:finalize-resolved --days=2

# Testes e formatação
docker compose exec app php artisan test
docker compose exec app ./vendor/bin/pint
```

## Estrutura

```
app/
├── Actions/Fortify/     → cadastro, redefinição e atualização de senha
├── Console/Commands/    → FinalizeResolvedTickets (agendado em routes/console.php)
├── Enums/               → TicketStatus, TicketStatusGroup e UserPositions
├── Events/              → TicketCreated, TicketAnswered e TicketResolved
├── Helpers/             → LogHelper (log padronizado de exceções)
├── Http/Controllers/    → Auth, Home, Ticket, Chat e Notification
├── Listeners/           → disparam as notificações de cada evento
├── Models/              → User, Ticket, Chat e Category
├── Notifications/       → notificações em fila (database + mail)
├── Policies/            → TicketPolicy
└── View/Components/     → NotificationBell
resources/views/
├── Layouts/             → master com drawer e navbar
├── components/          → cards, modal, toast, logo e sino de notificações
├── partials/            → cabeçalho de página com breadcrumb
├── auth/                → login, registro e redefinição de senha
├── home/                → página inicial com atalhos
├── notification/        → listagem de notificações
└── ticket/              → listagem, formulário e visualização com conversa
docker/                  → Dockerfile da imagem PHP 8.4
```

## O que ficou de fora

Itens que não entraram no escopo desta versão:

- Gestão de categorias pela interface (hoje vêm da migration: Hardware, Software e Rede)
- Gestão de papéis pela interface (promover usuário a técnico ou admin)
- Fluxo de cancelamento (o status *Cancelado* existe no enum, mas nenhuma ação o aplica)
- Testes de feature com Pest

---

Feito por [Alison Faria](https://alisonfaria.com.br) ⚡
