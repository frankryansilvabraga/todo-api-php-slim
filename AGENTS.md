# Instruções para o agente

Projeto: to-do list com API REST em PHP 8.1+, Slim 4 e SQLite.

## Antes de publicar
1. Rode `composer install`, `composer test` e `php -l` em cada arquivo PHP.
2. Suba o servidor com `composer start` (em segundo plano) e teste o CRUD com curl
   em http://localhost:8080/api/tasks. Encerre o servidor depois.
3. Corrija apenas o que falhar.

## Publicação no GitHub
- Nunca faça commit de `vendor/`, `data/*.sqlite`, `.env`, zips, senhas ou tokens.
- Inclua o `composer.lock` no commit.
- Use a branch `main` e o GitHub CLI (`gh`).
- Crie o repositório `todo-api` como **privado**. Se já existir, pare e pergunte.
- Nunca use `git push --force`.
