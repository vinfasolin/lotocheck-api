# Estrutura do Projeto

```txt
app/Actions/Auth
app/Actions/Games
app/Actions/Results
app/Actions/Checks
app/Actions/Notifications
app/Services/External
app/Services/Google
app/Services/Lottery
app/Http/Controllers/Api/V1
app/Http/Requests
app/Http/Resources
app/Models
app/Enums
app/DTOs
app/Support
```

## Decisões de arquitetura

- Controllers finos.
- Regras de negócio em Actions e Services.
- Integrações externas isoladas em `Services/External`.
- Regras de loteria isoladas em classes específicas.
- Dados de API entregues via Resources.
- Validação de entrada em Form Requests.
