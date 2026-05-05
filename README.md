# LotoCheck API — Laravel Backend

Backend em **Laravel 12 + PHP 8.4** para o projeto **LotoCheck**.

A API permite cadastrar jogos de loterias, consultar resultados oficiais, comparar jogos com concursos, identificar possíveis prêmios, suportar **Lotomania com aposta espelho**, autenticar usuários por e-mail/senha, Google Login ou visitante, e enviar notificação por e-mail usando uma Mini Mail API externa.

Este README foi escrito para deixar o backend bem documentado no GitHub e também servir como contrato técnico para construção do front-end Vue.js.

---

## Sumário

- [1. Visão geral](#1-visão-geral)
- [2. Status atual do projeto](#2-status-atual-do-projeto)
- [3. Stack técnica](#3-stack-técnica)
- [4. Arquitetura](#4-arquitetura)
- [5. Requisitos locais](#5-requisitos-locais)
- [6. Instalação](#6-instalação)
- [7. Configuração do .env](#7-configuração-do-env)
- [8. Banco de dados](#8-banco-de-dados)
- [9. Rodando a API localmente](#9-rodando-a-api-localmente)
- [10. OpenAPI / Swagger](#10-openapi--swagger)
- [11. Autenticação](#11-autenticação)
- [12. Loterias suportadas](#12-loterias-suportadas)
- [13. Regras de jogos](#13-regras-de-jogos)
- [14. Contratos para o front-end](#14-contratos-para-o-front-end)
- [15. Endpoints](#15-endpoints)
- [16. Payloads e respostas](#16-payloads-e-respostas)
- [17. Tratamento de erros](#17-tratamento-de-erros)
- [18. Comandos Artisan](#18-comandos-artisan)
- [19. Testes automatizados](#19-testes-automatizados)
- [20. Integração com front-end Vue.js](#20-integração-com-front-end-vuejs)
- [21. Segurança](#21-segurança)
- [22. Deploy](#22-deploy)
- [23. Checklist para o GitHub](#23-checklist-para-o-github)

---

## 1. Visão geral

O **LotoCheck API** é o backend de um sistema web para controle e conferência de jogos de loterias.

Funcionalidades principais:

```txt
Cadastro de usuários
Login com e-mail e senha
Login com Google
Acesso como visitante
Cadastro de jogos
Edição de jogos
Exclusão de jogos
Listagem de jogos do usuário logado
Consulta de resultados públicos
Sincronização de resultados da API pública de loterias
Conferência individual de jogo
Conferência de todos os jogos ativos
Histórico de conferências
Listagem de possíveis ganhadores
Suporte a Lotomania com espelho
Envio de e-mail quando houver possível prêmio
Documentação OpenAPI/Swagger
Testes automatizados
```

A API pública usada para resultados é:

```txt
https://loteriascaixa-api.herokuapp.com/api
```

A Mini Mail API usada para envio de e-mails é externa e recebe requisições JSON.

---

## 2. Status atual do projeto

Estado validado em ambiente local:

```txt
API local funcionando
OpenAPI/Scramble funcionando
Cadastro de usuário OK
Login com e-mail e senha OK
Login com Google OK
Login visitante OK
Auth/me OK
Logout OK
CRUD de jogos OK
Consulta de resultados OK
Conferência individual OK
Conferência geral OK
Histórico OK
Possíveis ganhadores OK
Lotomania com espelho OK
Notificação por e-mail OK
Comandos Artisan OK
Testes automatizados OK
```

Última suíte validada:

```txt
Tests: 51 passed
Assertions: 444
```

Documentação local:

```txt
https://lotocheck-api.test/docs/api
```

OpenAPI JSON:

```txt
https://lotocheck-api.test/docs/api.json
```

---

## 3. Stack técnica

```txt
PHP 8.4
Laravel 12
MySQL
Laravel Sanctum
Google Client para validação de token
Laravel HTTP Client
Dedoc Scramble / OpenAPI
PHPUnit / Laravel Test
Laragon em desenvolvimento local
```

Pacotes principais esperados:

```txt
laravel/framework
laravel/sanctum
google/apiclient
dedoc/scramble
```

---

## 4. Arquitetura

O projeto foi estruturado com uma arquitetura enxuta, mas profissional para portfólio.

### Camadas principais

```txt
Controllers
Requests
Resources
Actions
Services
Rules
DTOs
Enums
Models
Commands
Tests
```

### Ideia geral

```txt
Controller
  recebe a requisição
  valida autorização básica
  chama Action
  retorna Resource/JSON

Request
  valida payload
  aplica validações específicas de regra de loteria

Action
  concentra caso de uso
  orquestra Models, Services e regras

Service
  integra API externa
  encapsula regra técnica/reutilizável

Rule
  define regra por loteria
  valida quantidade, faixa, repetição e prêmios

Resource
  padroniza resposta JSON

Command
  executa rotinas automáticas via Artisan/scheduler
```

---

## 5. Requisitos locais

Para rodar o projeto:

```txt
PHP 8.4+
Composer
MySQL
Laragon ou ambiente equivalente
Extensão cURL
Extensão OpenSSL
Extensão PDO MySQL
Node.js apenas para o front-end
```

No ambiente local validado:

```txt
PHP 8.4.16
Laravel 12
MySQL via Laragon
Domínio local: https://lotocheck-api.test
```

---

## 6. Instalação

Clonar o projeto:

```bash
git clone https://github.com/seu-usuario/lotocheck-api.git
cd lotocheck-api
```

Instalar dependências:

```bash
composer install
```

Criar arquivo `.env`:

```bash
cp .env.example .env
```

Gerar chave da aplicação:

```bash
php artisan key:generate
```

Rodar migrations:

```bash
php artisan migrate
```

Limpar caches:

```bash
php artisan optimize:clear
```

---

## 7. Configuração do .env

Exemplo recomendado:

```env
APP_NAME=LotoCheck
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=https://lotocheck-api.test

FRONTEND_URL=http://localhost:5173

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lotocheck
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_DOMAIN=localhost

SANCTUM_STATEFUL_DOMAINS=localhost:5173,127.0.0.1:5173

LOTTERY_API_BASE_URL=https://loteriascaixa-api.herokuapp.com/api
LOTTERY_HTTP_TIMEOUT=20

GOOGLE_CLIENT_ID=764728744073-4h8l7638uom853plt0hdsicn9avugf3p.apps.googleusercontent.com

MINI_MAIL_BASE_URL=https://seudominio.com.br/mini-mail-api
MINI_MAIL_API_KEY=
MINI_MAIL_TIMEOUT=20
MINI_MAIL_FROM_NAME=LotoCheck
```

Depois de alterar `.env`:

```bash
php artisan optimize:clear
php artisan config:clear
```

---

## 8. Banco de dados

Banco usado localmente:

```txt
lotocheck
```

Principais tabelas esperadas:

```txt
users
personal_access_tokens
lottery_games
lottery_results
game_checks
email_notifications
cache
jobs
sessions
```

### Relações principais

```txt
User hasMany LotteryGame
LotteryGame belongsTo User
LotteryGame hasMany GameCheck
LotteryResult hasMany GameCheck
GameCheck belongsTo LotteryGame
GameCheck belongsTo LotteryResult
EmailNotification belongsTo User
EmailNotification belongsTo GameCheck
```

---

## 9. Rodando a API localmente

Com servidor embutido:

```bash
php artisan serve
```

Ou com Laragon/domínio local:

```txt
https://lotocheck-api.test
```

Health check:

```txt
GET /api/v1/health
```

Resposta esperada:

```json
{
  "name": "LotoCheck",
  "status": "ok",
  "php": "8.4.16",
  "time": "2026-05-04T13:53:53.050244Z"
}
```

---

## 10. OpenAPI / Swagger

O projeto usa Scramble para gerar documentação OpenAPI.

URLs locais:

```txt
https://lotocheck-api.test/docs/api
https://lotocheck-api.test/docs/api.json
```

O JSON OpenAPI atual expõe:

```txt
openapi: 3.1.0
title: LotoCheck
version: 0.0.1
server: https://lotocheck-api.test/api
```

Grupos principais:

```txt
Auth
GameCheck
LotteryGame
LotteryResult
Me
```

Para publicar configuração do Scramble:

```bash
php artisan vendor:publish --tag=scramble-config
```

Alternativo:

```bash
php artisan vendor:publish --provider="Dedoc\Scramble\ScrambleServiceProvider"
```

---

## 11. Autenticação

A API usa Laravel Sanctum com Bearer Token.

Formato de autenticação:

```txt
Authorization: Bearer TOKEN
```

Após login/cadastro/visitante/Google, o backend retorna:

```json
{
  "message": "Login realizado com sucesso.",
  "token_type": "Bearer",
  "token": "1|TOKEN...",
  "user": {
    "id": 1,
    "name": "Vinicius Fasolin",
    "email": "vinicius@example.com",
    "provider": "email",
    "avatar_url": null,
    "last_login_at": "2026-05-04T14:03:20.000000Z",
    "created_at": "2026-05-04T13:59:17.000000Z"
  }
}
```

Providers suportados:

```txt
email
google
guest
```

---

## 12. Loterias suportadas

```txt
megasena
quina
lotofacil
lotomania
```

Labels:

```txt
Mega-Sena
Quina
Lotofácil
Lotomania
```

---

## 13. Regras de jogos

### Mega-Sena

```txt
Tipo: megasena
Mínimo: 6 números
Máximo: 15 números
Faixa: 01 a 60
Prêmios: 4, 5 e 6 acertos
```

### Quina

```txt
Tipo: quina
Mínimo: 5 números
Máximo: 15 números
Faixa: 01 a 80
Prêmios: 2, 3, 4 e 5 acertos
```

### Lotofácil

```txt
Tipo: lotofacil
Mínimo: 15 números
Máximo: 20 números
Faixa: 01 a 25
Prêmios: 11, 12, 13, 14 e 15 acertos
```

### Lotomania

```txt
Tipo: lotomania
Quantidade: 50 números
Faixa: 00 a 99
Prêmios: 0, 15, 16, 17, 18, 19 e 20 acertos
```

### Lotomania com espelho

A Lotomania deve suportar aposta espelho.

Regra:

```txt
O usuário cadastra 50 números.
Se use_mirror = true, o backend gera automaticamente os outros 50 números.
Na conferência, o backend compara:
1. jogo principal
2. jogo espelho
```

Exemplo:

```json
{
  "numbers": ["00", "01", "...", "49"],
  "use_mirror": true
}
```

Retorno:

```json
{
  "numbers": ["00", "01", "...", "49"],
  "mirror_numbers": ["50", "51", "...", "99"],
  "use_mirror": true
}
```

---

## 14. Contratos para o front-end

Base URL do front-end:

```env
VITE_API_BASE_URL=https://lotocheck-api.test/api/v1
```

Headers padrão:

```txt
Accept: application/json
Content-Type: application/json
Authorization: Bearer TOKEN
```

O front-end deve guardar:

```txt
token
token_type
user
```

Sugestão de localStorage:

```txt
lotocheck_token
lotocheck_token_type
lotocheck_user
```

---

## 15. Endpoints

### Health

```txt
GET /api/v1/health
```

### Auth

```txt
POST /api/v1/auth/register
POST /api/v1/auth/login
POST /api/v1/auth/google
POST /api/v1/auth/guest
GET  /api/v1/auth/me
POST /api/v1/auth/logout
```

### Me

```txt
GET /api/v1/me/summary
```

### Games

```txt
GET    /api/v1/games
POST   /api/v1/games
GET    /api/v1/games/{game}
PUT    /api/v1/games/{game}
DELETE /api/v1/games/{game}
POST   /api/v1/games/{game}/check
```

### Checks

```txt
POST /api/v1/checks/my-games
GET  /api/v1/checks/history
GET  /api/v1/checks/winners
```

### Results

```txt
GET  /api/v1/results/latest/{lottery}
GET  /api/v1/results/{lottery}/{contest}
POST /api/v1/results/sync/latest/{lottery}
POST /api/v1/results/sync/{lottery}/{contest}
```

---

## 16. Payloads e respostas

### Register

```txt
POST /api/v1/auth/register
```

Body:

```json
{
  "name": "Vinicius Fasolin",
  "email": "vinicius@example.com",
  "password": "Senha123",
  "password_confirmation": "Senha123"
}
```

Resposta:

```txt
201 Created
```

```json
{
  "message": "Cadastro realizado com sucesso.",
  "token_type": "Bearer",
  "token": "TOKEN",
  "user": {}
}
```

---

### Login

```txt
POST /api/v1/auth/login
```

Body:

```json
{
  "email": "vinicius@example.com",
  "password": "Senha123"
}
```

Resposta:

```json
{
  "message": "Login realizado com sucesso.",
  "token_type": "Bearer",
  "token": "TOKEN",
  "user": {}
}
```

---

### Google Login

```txt
POST /api/v1/auth/google
```

Body:

```json
{
  "credential": "GOOGLE_CREDENTIAL_JWT"
}
```

Resposta:

```json
{
  "message": "Login com Google realizado com sucesso.",
  "token_type": "Bearer",
  "token": "TOKEN",
  "user": {}
}
```

O front-end deve usar Google Identity Services para obter `credential`.

Client ID:

```txt
764728744073-4h8l7638uom853plt0hdsicn9avugf3p.apps.googleusercontent.com
```

---

### Guest Login

```txt
POST /api/v1/auth/guest
```

Body:

```json
{
  "name": "Visitante Teste"
}
```

Resposta:

```json
{
  "message": "Acesso visitante realizado com sucesso.",
  "token_type": "Bearer",
  "token": "TOKEN",
  "user": {
    "provider": "guest"
  }
}
```

---

### Criar jogo

```txt
POST /api/v1/games
```

Body:

```json
{
  "lottery_type": "megasena",
  "name": "Minha Mega",
  "numbers": ["01", "02", "03", "04", "05", "06"],
  "use_mirror": false,
  "notify_by_email": true,
  "alert_email": "usuario@email.com",
  "is_active": true
}
```

Resposta:

```json
{
  "message": "Jogo cadastrado com sucesso.",
  "game": {
    "id": 1,
    "lottery_type": "megasena",
    "lottery_label": "Mega-Sena",
    "name": "Minha Mega",
    "numbers": ["01", "02", "03", "04", "05", "06"],
    "mirror_numbers": null,
    "use_mirror": false,
    "notify_by_email": true,
    "alert_email": "usuario@email.com",
    "is_active": true,
    "last_checked_contest": null,
    "created_at": "2026-05-04T14:18:40.000000Z",
    "updated_at": "2026-05-04T14:18:40.000000Z"
  }
}
```

---

### Criar Lotomania com espelho

```json
{
  "lottery_type": "lotomania",
  "name": "Minha Lotomania com espelho",
  "numbers": [
    "00", "01", "02", "03", "04", "05", "06", "07", "08", "09",
    "10", "11", "12", "13", "14", "15", "16", "17", "18", "19",
    "20", "21", "22", "23", "24", "25", "26", "27", "28", "29",
    "30", "31", "32", "33", "34", "35", "36", "37", "38", "39",
    "40", "41", "42", "43", "44", "45", "46", "47", "48", "49"
  ],
  "use_mirror": true,
  "notify_by_email": true,
  "alert_email": "usuario@email.com"
}
```

Resposta esperada:

```json
{
  "game": {
    "lottery_type": "lotomania",
    "use_mirror": true,
    "numbers": ["00", "...", "49"],
    "mirror_numbers": ["50", "...", "99"]
  }
}
```

---

### Atualizar jogo

```txt
PUT /api/v1/games/{game}
```

Body:

```json
{
  "lottery_type": "megasena",
  "name": "Minha Mega atualizada",
  "numbers": ["01", "02", "03", "04", "05", "06"],
  "use_mirror": false,
  "notify_by_email": true,
  "alert_email": "usuario@email.com",
  "is_active": true
}
```

Resposta:

```json
{
  "message": "Jogo atualizado com sucesso.",
  "game": {}
}
```

---

### Excluir jogo

```txt
DELETE /api/v1/games/{game}
```

Resposta:

```json
{
  "message": "Jogo excluído com sucesso."
}
```

---

### Conferir jogo individual

```txt
POST /api/v1/games/{game}/check
```

Resposta:

```json
{
  "message": "Jogo conferido com sucesso.",
  "checks": [
    {
      "id": 1,
      "game": {},
      "result": {},
      "contest_number": 3003,
      "checked_numbers": ["08", "24", "27", "37", "47", "55"],
      "drawn_numbers": ["08", "24", "27", "37", "47", "55"],
      "hit_numbers": ["08", "24", "27", "37", "47", "55"],
      "hits_count": 6,
      "prize_label": "6 acertos",
      "prize_amount": 0,
      "has_prize": true,
      "is_mirror": false,
      "notified_at": "2026-05-04T14:19:38.000000Z",
      "checked_at": "2026-05-04T14:22:04.000000Z"
    }
  ]
}
```

Em Lotomania com espelho, podem retornar duas conferências:

```txt
checks[0].is_mirror = false
checks[1].is_mirror = true
```

---

### Conferir todos os jogos

```txt
POST /api/v1/checks/my-games
```

Resposta:

```json
{
  "message": "Jogos conferidos com sucesso.",
  "checks": []
}
```

---

### Histórico de conferências

```txt
GET /api/v1/checks/history
```

Resposta paginada:

```json
{
  "data": [],
  "links": {},
  "meta": {}
}
```

---

### Possíveis ganhadores

```txt
GET /api/v1/checks/winners
```

Retorna apenas conferências com:

```txt
has_prize = true
```

---

### Último resultado

```txt
GET /api/v1/results/latest/megasena
GET /api/v1/results/latest/quina
GET /api/v1/results/latest/lotofacil
GET /api/v1/results/latest/lotomania
```

Resposta:

```json
{
  "result": {
    "id": 1,
    "lottery_type": "megasena",
    "lottery_label": "Mega-Sena",
    "contest_number": 3003,
    "draw_date": "2026-05-02",
    "numbers": ["08", "24", "27", "37", "47", "55"],
    "prizes": [],
    "synced_at": "2026-05-04T14:22:04.000000Z"
  }
}
```

---

### Resultado por concurso

```txt
GET /api/v1/results/megasena/3003
```

---

### Dashboard summary

```txt
GET /api/v1/me/summary
```

Resposta:

```json
{
  "games_count": 2,
  "active_games_count": 2,
  "winner_checks_count": 1,
  "latest_games": [],
  "latest_checks": []
}
```

---

## 17. Tratamento de erros

### Erro de validação

Status:

```txt
422
```

Exemplo:

```json
{
  "message": "O jogo não pode conter números repetidos.",
  "errors": {
    "numbers": [
      "O jogo não pode conter números repetidos."
    ]
  }
}
```

### Não autenticado

Status:

```txt
401
```

```json
{
  "message": "Unauthenticated."
}
```

### Proibido

Status:

```txt
403
```

Quando o usuário tenta acessar recurso de outro usuário.

### Não encontrado

Status:

```txt
404
```

Quando o recurso não existe.

---

## 18. Comandos Artisan

### Sincronizar últimos resultados

```bash
php artisan lottery:sync-latest
```

Saída validada:

```txt
Syncing Mega-Sena...
Mega-Sena concurso 3003 sincronizado.
Syncing Quina...
Quina concurso 7015 sincronizado.
Syncing Lotofácil...
Lotofácil concurso 3675 sincronizado.
Syncing Lotomania...
Lotomania concurso 2918 sincronizado.
```

### Conferir prêmios dos jogos ativos

```bash
php artisan lottery:check-prizes
```

Saída validada:

```txt
Conferências realizadas: 3
Possíveis prêmios encontrados: 0
```

### Agendamento recomendado

Em produção, é possível agendar no Laravel Scheduler:

```php
$schedule->command('lottery:sync-latest')->hourly();
$schedule->command('lottery:check-prizes')->hourly();
```

No cron do servidor:

```bash
* * * * * cd /path/to/lotocheck-api && php artisan schedule:run >> /dev/null 2>&1
```

---

## 19. Testes automatizados

Rodar todos os testes:

```bash
php artisan test
```

Rodar teste específico:

```bash
php artisan test --filter=CheckGameTest
```

Último estado validado:

```txt
Tests: 51 passed
Assertions: 444
```

Blocos cobertos:

```txt
Unit/Lottery
Auth
Games
Checks
Results
Notifications
Commands
```

Testes principais:

```txt
tests/Unit/Lottery/LotomaniaRuleTest.php
tests/Unit/Lottery/MegaSenaRuleTest.php

tests/Feature/Auth/RegisterTest.php
tests/Feature/Auth/LoginWithEmailTest.php
tests/Feature/Auth/LoginAsGuestTest.php
tests/Feature/Auth/MeAndLogoutTest.php

tests/Feature/Games/CreateGameTest.php
tests/Feature/Games/UpdateGameTest.php
tests/Feature/Games/DeleteGameTest.php
tests/Feature/Games/ListGameTest.php
tests/Feature/Games/CheckGameTest.php

tests/Feature/Checks/CheckMyGamesTest.php
tests/Feature/Checks/GameCheckHistoryTest.php

tests/Feature/Results/LotteryResultTest.php
tests/Feature/Notifications/PrizeNotificationTest.php

tests/Feature/Commands/SyncLotteryResultsCommandTest.php
tests/Feature/Commands/CheckLotteryPrizesCommandTest.php
```

---

## 20. Integração com front-end Vue.js

Configuração sugerida do front:

```env
VITE_APP_NAME=LotoCheck
VITE_API_BASE_URL=https://lotocheck-api.test/api/v1
VITE_GOOGLE_CLIENT_ID=764728744073-4h8l7638uom853plt0hdsicn9avugf3p.apps.googleusercontent.com
VITE_STORAGE_PREFIX=lotocheck
```

### Dependências recomendadas no front

```bash
npm install axios pinia vue-router @vueuse/core
```

### Cliente Axios esperado

```js
import axios from 'axios'

export const apiClient = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
})
```

Interceptor:

```txt
Se existir token, enviar Authorization: Bearer TOKEN
Se receber 401, limpar sessão e redirecionar para login
```

### Telas recomendadas

Públicas:

```txt
/
 /login
 /register
 /results
```

Protegidas:

```txt
/dashboard
/games
/games/new
/games/:id/edit
/checks/history
/checks/winners
```

### Fluxo de front-end

```txt
Usuário acessa home
Escolhe login e-mail, Google ou visitante
Recebe token
Vai para dashboard
Cadastra jogos
Consulta resultados
Confere jogo individual ou todos
Visualiza histórico
Visualiza possíveis ganhadores
Recebe e-mail se houver prêmio e notificação estiver ativa
```

---

## 21. Segurança

Cuidados aplicados/recomendados:

```txt
Não expor segredos no front-end
Não chamar Mini Mail API diretamente no Vue
Google Client ID pode ficar público
Google Client Secret não deve existir no front
Usar Bearer Token do Sanctum
Invalidar token no logout
Validar propriedade do jogo em show/update/delete/check
Bloquear acesso a jogos de outro usuário
Validar números no backend, mesmo com validação no front
Não versionar .env
```

---

## 22. Deploy

Checklist de produção:

```txt
APP_ENV=production
APP_DEBUG=false
APP_URL=https://api.seudominio.com
FRONTEND_URL=https://seudominio.com
Configurar banco de produção
Configurar GOOGLE_CLIENT_ID correto
Configurar MINI_MAIL_BASE_URL
Configurar MINI_MAIL_API_KEY
Rodar php artisan migrate --force
Rodar php artisan config:cache
Rodar php artisan route:cache
Rodar php artisan view:cache
Configurar scheduler no cron
Configurar HTTPS
Configurar CORS para domínio real do front
```

Comandos:

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 23. Checklist para o GitHub

Antes de publicar:

```txt
[ ] Remover segredos reais do .env
[ ] Atualizar .env.example
[ ] Garantir que .env está no .gitignore
[ ] Rodar php artisan test
[ ] Garantir OpenAPI funcionando
[ ] Atualizar README
[ ] Adicionar prints da documentação Swagger
[ ] Adicionar exemplos de curl
[ ] Adicionar instruções para front-end
[ ] Adicionar licença se desejar
```

---

## 24. Estado final atual

O backend está pronto para iniciar o front-end.

Resumo:

```txt
Backend Laravel funcional
API documentada com OpenAPI
Testes automatizados passando
Comandos funcionando
Contratos prontos para Vue.js
Lotomania com espelho validada
Notificação por e-mail validada
```

Próximo passo recomendado:

```txt
Criar o projeto Vue.js lotocheck-web
Configurar .env
Criar apiClient
Implementar autenticação
Implementar CRUD de jogos
Implementar conferências e resultados
```
