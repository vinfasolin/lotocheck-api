# Configuração Inicial

1. Instale PHP 8.4, Composer e uma extensão de banco compatível.
2. Rode `composer install`.
3. Copie `.env.example` para `.env`.
4. Rode `php artisan key:generate`.
5. Configure banco de dados no `.env`.
6. Configure `GOOGLE_CLIENT_ID`.
7. Configure `MINI_MAIL_BASE_URL` e `MINI_MAIL_API_KEY`, se houver.
8. Rode `php artisan migrate`.
9. Rode `php artisan serve`.
10. Teste `GET /api/v1/health`.
