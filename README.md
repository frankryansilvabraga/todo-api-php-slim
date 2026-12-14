# To-do API (PHP + Slim 4 + SQLite)

## Requisitos
PHP 8.1+ com a extensão `pdo_sqlite`, e Composer.

## Rodar
```bash
composer install
composer start
```
Abra http://localhost:8080

## Endpoints
| Método | Rota | Corpo | Resposta |
|---|---|---|---|
| GET | /api/tasks (`?done=true` ou `false`) | | 200 |
| GET | /api/tasks/{id} | | 200 / 404 |
| POST | /api/tasks | `{"title":"..."}` | 201 / 422 |
| PATCH | /api/tasks/{id} | `{"title":"...","done":true}` | 200 / 404 / 422 |
| DELETE | /api/tasks/{id} | | 204 / 404 |

```bash
curl -X POST http://localhost:8080/api/tasks -H "Content-Type: application/json" -d '{"title":"Estudar Slim"}'
```
(No PowerShell, use `curl.exe` e ajuste as aspas, ou teste pela página.)

## Testes
```bash
composer test
```

A API não tem autenticação: use localmente. Antes de colocar na internet, adicione login.
